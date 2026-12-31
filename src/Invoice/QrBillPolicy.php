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

namespace Markocupic\ContaoCrmBundle\Invoice;

use Markocupic\ContaoCrmBundle\Config\InvoiceType;

/**
 * Decides whether the Swiss QR bill is appended to an invoice.
 */
class QrBillPolicy
{
    /**
     * The QR bill is appended to PDF invoices that have been delivered to the customer,
     * unless it has been switched off for the service (tl_crm_service.omitQrBill).
     */
    public function isQrBillAppended(string $format, string $invoiceType, bool $omitQrBill): bool
    {
        if ('pdf' !== $format || $omitQrBill) {
            return false;
        }

        return InvoiceType::INVOICE_DELIVERED === $invoiceType;
    }
}
