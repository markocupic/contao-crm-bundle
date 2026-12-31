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

namespace Markocupic\ContaoCrmBundle\Tests\Invoice;

use Markocupic\ContaoCrmBundle\Invoice\Exception\InvalidInvoiceNumberException;
use Markocupic\ContaoCrmBundle\Invoice\InvoiceNumberValidator;
use PHPUnit\Framework\TestCase;

class InvoiceNumberValidatorTest extends TestCase
{
    /**
     * @dataProvider provideValidInvoiceNumbers
     */
    public function testAcceptsValidInvoiceNumbers(string $invoiceNumber, string $reference): void
    {
        $validator = new InvoiceNumberValidator();

        $validator->validate($invoiceNumber);

        $this->assertSame($reference, $validator->normalize($invoiceNumber));
    }

    public static function provideValidInvoiceNumbers(): iterable
    {
        yield 'digits' => ['1217', '1217'];

        yield 'special characters are ignored' => ['0118-12/2026', '0118122026'];

        yield 'letters are converted to upper case' => ['re-2026-0042', 'RE20260042'];

        yield '21 letters and digits' => ['123456789-123456789-123', '123456789123456789123'];
    }

    /**
     * @dataProvider provideEmptyInvoiceNumbers
     */
    public function testRejectsAnEmptyInvoiceNumber(string $invoiceNumber): void
    {
        try {
            (new InvoiceNumberValidator())->validate($invoiceNumber);
            $this->fail('The invoice number should have been rejected.');
        } catch (InvalidInvoiceNumberException $e) {
            $this->assertSame('ERR.crmInvoiceNumberMissing', $e->getTranslationKey());
            $this->assertSame([], $e->getTranslationParameters());
        }
    }

    public static function provideEmptyInvoiceNumbers(): iterable
    {
        yield 'empty' => [''];

        yield 'spaces' => ['   '];

        yield 'special characters only' => ['-/-'];
    }

    public function testRejectsAnInvoiceNumberWithMoreThan21LettersAndDigits(): void
    {
        try {
            (new InvoiceNumberValidator())->validate('1234567890-1234567890-12');
            $this->fail('The invoice number should have been rejected.');
        } catch (InvalidInvoiceNumberException $e) {
            $this->assertSame('ERR.crmInvoiceNumberTooLong', $e->getTranslationKey());
            $this->assertSame(['1234567890-1234567890-12', 21], $e->getTranslationParameters());
        }
    }
}
