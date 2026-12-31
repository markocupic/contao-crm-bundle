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

namespace Markocupic\ContaoCrmBundle\DataContainer;

use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\DataContainer;
use Doctrine\DBAL\Connection;
use Markocupic\ContaoCrmBundle\Invoice\Exception\InvalidInvoiceNumberException;
use Markocupic\ContaoCrmBundle\QrCodeBill\QrInvoiceGenerator;

/**
 * Keeps tl_crm_service.paymentReference in sync with the invoice number.
 *
 * The payment reference is the ISO 11649 creditor reference that is printed on the
 * Swiss QR bill ("RF" + two check digits + the letters and digits of the invoice number).
 */
class PaymentReferenceListener
{
    public function __construct(
        private readonly Connection $connection,
        private readonly QrInvoiceGenerator $qrInvoiceGenerator,
    ) {
    }

    /**
     * Store the payment reference when the service is saved.
     */
    #[AsCallback(table: 'tl_crm_service', target: 'config.onsubmit')]
    public function storePaymentReference(DataContainer $dc): void
    {
        if (!$dc->id) {
            return;
        }

        $invoiceNumber = $this->connection->fetchOne('SELECT invoiceNumber FROM tl_crm_service WHERE id = ?', [$dc->id]);

        if (false === $invoiceNumber) {
            return;
        }

        $this->connection->update(
            'tl_crm_service',
            ['paymentReference' => $this->getPaymentReference((string) $invoiceNumber)],
            ['id' => $dc->id],
        );
    }

    /**
     * Always show the reference that belongs to the stored invoice number
     * (also for services that have been saved before the field existed).
     */
    #[AsCallback(table: 'tl_crm_service', target: 'fields.paymentReference.load')]
    public function loadPaymentReference(mixed $value, DataContainer $dc): string
    {
        $record = $dc->getCurrentRecord();

        return $this->getPaymentReference((string) ($record['invoiceNumber'] ?? ''));
    }

    /**
     * Returns an empty string, if the invoice number can not be used as payment reference
     * (empty or more than 21 letters and digits).
     */
    public function getPaymentReference(string $invoiceNumber): string
    {
        try {
            return $this->qrInvoiceGenerator->generateReference($invoiceNumber);
        } catch (InvalidInvoiceNumberException) {
            return '';
        }
    }
}
