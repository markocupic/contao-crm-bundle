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

use Markocupic\ContaoCrmBundle\Config\InvoiceType;
use Markocupic\ContaoCrmBundle\Invoice\QrBillPolicy;
use PHPUnit\Framework\TestCase;

class QrBillPolicyTest extends TestCase
{
    /**
     * @dataProvider provideCases
     */
    public function testDecidesWhetherTheQrBillIsAppended(bool $expected, string $format, string $invoiceType, bool $omitQrBill): void
    {
        $this->assertSame($expected, (new QrBillPolicy())->isQrBillAppended($format, $invoiceType, $omitQrBill));
    }

    public static function provideCases(): iterable
    {
        yield 'delivered PDF invoice: with QR bill by default' => [true, 'pdf', InvoiceType::INVOICE_DELIVERED, false];

        yield 'switched off for the service' => [false, 'pdf', InvoiceType::INVOICE_DELIVERED, true];

        yield 'docx invoice' => [false, 'docx', InvoiceType::INVOICE_DELIVERED, false];

        yield 'invoice not delivered yet' => [false, 'pdf', InvoiceType::INVOICE_NOT_DELIVERED, false];

        yield 'calculation' => [false, 'pdf', InvoiceType::CALCULATION, false];

        yield 'no invoice type' => [false, 'pdf', '', false];
    }
}
