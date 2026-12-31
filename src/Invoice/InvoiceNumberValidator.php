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

use Markocupic\ContaoCrmBundle\Invoice\Exception\InvalidInvoiceNumberException;

/**
 * The payment reference of the Swiss QR bill (ISO 11649) is built from the letters
 * and digits of the invoice number. It must not be empty or longer than 21 characters.
 */
class InvoiceNumberValidator
{
    public const MAX_LENGTH = 21;

    /**
     * Returns the letters and digits of the invoice number in upper case.
     */
    public function normalize(string $invoiceNumber): string
    {
        return strtoupper((string) preg_replace('/[^A-Z0-9]/i', '', $invoiceNumber));
    }

    /**
     * @throws InvalidInvoiceNumberException
     */
    public function validate(string $invoiceNumber): void
    {
        $reference = $this->normalize($invoiceNumber);

        if ('' === $reference) {
            throw InvalidInvoiceNumberException::missing();
        }

        if (\strlen($reference) > self::MAX_LENGTH) {
            throw InvalidInvoiceNumberException::tooLong($invoiceNumber, self::MAX_LENGTH);
        }
    }
}
