<?php

declare(strict_types=1);

/*
 * This file is part of Contao CRM Bundle.
 *
 * (c) Marko Cupic <m.cupic@gmx.ch>
 * @license GPL-3.0-or-later
 * For the full copyright and license information,
 * please view the LICENSE file that was distributed with this source code.
 * @link https://github.com/markocupic/contao-crm-bundle
 */

namespace Markocupic\ContaoCrmBundle\Tests\QrCodeBill;

use Markocupic\ContaoCrmBundle\Invoice\Exception\InvalidInvoiceNumberException;
use Markocupic\ContaoCrmBundle\Invoice\Exception\InvalidQrBillDataException;
use Markocupic\ContaoCrmBundle\QrCodeBill\Creditor;
use Markocupic\ContaoCrmBundle\QrCodeBill\Deptor;
use Markocupic\ContaoCrmBundle\QrCodeBill\QrInvoiceGenerator;
use PHPUnit\Framework\TestCase;

class QrInvoiceGeneratorTest extends TestCase
{
    private string $projectDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->projectDir = sys_get_temp_dir().'/contao-crm-bundle-qr-invoice-'.bin2hex(random_bytes(6));

        mkdir($this->projectDir.'/system/tmp', 0777, true);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->projectDir.'/system/tmp/*') ?: []);
        rmdir($this->projectDir.'/system/tmp');
        rmdir($this->projectDir.'/system');
        rmdir($this->projectDir);

        parent::tearDown();
    }

    public function testGeneratesTheQrBill(): void
    {
        $file = (new QrInvoiceGenerator($this->projectDir))->generate(
            $this->createCreditor(),
            $this->createDeptor(),
            '0118-12/2026',
            120.50,
            'CHF',
            'de',
            'Test invoice',
        );

        $this->assertFileExists($file->getPathname());
        $this->assertStringStartsWith('%PDF-', (string) file_get_contents($file->getPathname()));
    }

    /**
     * The reference is "RF" + two check digits + the letters and digits of the invoice number.
     * It must not be wrapped a second time ("RF10RF511122026").
     *
     * @dataProvider provideInvoiceNumbers
     */
    public function testGeneratesTheCreditorReferenceFromTheInvoiceNumber(string $invoiceNumber, string $reference): void
    {
        $this->assertSame($reference, (new QrInvoiceGenerator($this->projectDir))->generateReference($invoiceNumber));
    }

    public static function provideInvoiceNumbers(): iterable
    {
        yield 'digits' => ['1122026', 'RF511122026'];

        yield 'special characters are ignored' => ['0118-12/2026', 'RF210118122026'];

        yield 'letters are converted to upper case' => ['re-2026-0042', 'RF97RE20260042'];
    }

    public function testDoesNotGenerateAReferenceWithoutInvoiceNumber(): void
    {
        $this->expectException(InvalidInvoiceNumberException::class);

        (new QrInvoiceGenerator($this->projectDir))->generateReference('');
    }

    /**
     * All missing values are reported at once, each with the property it belongs to.
     */
    public function testReportsTheMissingValuesOfTheDebtor(): void
    {
        try {
            (new QrInvoiceGenerator($this->projectDir))->generate(
                $this->createCreditor(),
                new Deptor('Example Club', 'Example Street', '', '', 'Lucerne', ''),
                '0118-12/2026',
                120.50,
            );

            $this->fail('The QR bill should not have been generated.');
        } catch (InvalidQrBillDataException $e) {
            $paths = array_column($e->getViolations(), 'path');

            $this->assertContains('ultimateDebtor.postalCode', $paths);
            $this->assertContains('ultimateDebtor.country', $paths);
            $this->assertNotContains('ultimateDebtor.city', $paths);
            $this->assertStringContainsString('ultimateDebtor.country', $e->getMessage());
        }
    }

    public function testReportsTheMissingIbanOfTheCreditor(): void
    {
        try {
            (new QrInvoiceGenerator($this->projectDir))->generate(
                new Creditor('Example Ltd.', 'Example Street', '1', '6000', 'Lucerne', 'CH', ''),
                $this->createDeptor(),
                '0118-12/2026',
                120.50,
            );

            $this->fail('The QR bill should not have been generated.');
        } catch (InvalidQrBillDataException $e) {
            $this->assertContains('creditorInformation.iban', array_column($e->getViolations(), 'path'));
        }
    }

    private function createCreditor(): Creditor
    {
        return new Creditor('Example Ltd.', 'Example Street', '1', '6000', 'Lucerne', 'CH', 'CH9300762011623852957');
    }

    private function createDeptor(): Deptor
    {
        return new Deptor('Example Club', 'Example Street', '', '6003', 'Lucerne', 'CH');
    }
}
