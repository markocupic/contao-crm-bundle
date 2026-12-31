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

use Markocupic\ContaoCrmBundle\Invoice\Exception\InvalidQrBillDataException;
use Markocupic\ContaoCrmBundle\Invoice\QrBillViolationFormatter;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

class QrBillViolationFormatterTest extends TestCase
{
    public function testListsTheFieldsWithTheirLabels(): void
    {
        $exception = InvalidQrBillDataException::fromViolations([
            ['path' => 'ultimateDebtor.country', 'message' => 'This value should not be blank.'],
            ['path' => 'creditorInformation.iban', 'message' => 'This value should not be blank.'],
            // Unknown properties are shown as they are
            ['path' => 'some.newProperty', 'message' => 'This value is not valid.'],
        ]);

        $translations = [
            'ERR.crmQrBillDataInvalid' => 'Bitte prüfen Sie: %s',
            'ERR.crmQrBillField_ultimateDebtor_country' => 'Kunde: Land',
            'ERR.crmQrBillField_creditorInformation_iban' => 'Firma: IBAN',
        ];

        $translator = $this->createMock(TranslatorInterface::class);
        $translator
            ->method('trans')
            ->willReturnCallback(
                // Like the Contao translator: unknown keys are returned as they are
                static fn (string $id, array $parameters = []): string => isset($translations[$id]) ? vsprintf($translations[$id], $parameters) : $id,
            )
        ;

        $this->assertSame(
            'Bitte prüfen Sie: Kunde: Land (This value should not be blank.); Firma: IBAN (This value should not be blank.); some.newProperty (This value is not valid.)',
            (new QrBillViolationFormatter($translator))->format($exception),
        );
    }
}
