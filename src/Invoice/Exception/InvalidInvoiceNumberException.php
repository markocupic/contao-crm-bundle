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

namespace Markocupic\ContaoCrmBundle\Invoice\Exception;

/**
 * The invoice number can not be used as payment reference of the Swiss QR bill.
 *
 * The message is meant for the log, the translation key and its parameters for the back end user.
 */
class InvalidInvoiceNumberException extends \RuntimeException
{
    /**
     * @param array<int, string|int> $translationParameters
     */
    private function __construct(
        string $message,
        private readonly string $translationKey,
        private readonly array $translationParameters = [],
    ) {
        parent::__construct($message);
    }

    public static function missing(): self
    {
        return new self('The invoice number must not be empty.', 'ERR.crmInvoiceNumberMissing');
    }

    public static function tooLong(string $invoiceNumber, int $maxLength): self
    {
        return new self(
            \sprintf('The invoice number "%s" must not contain more than %d letters and digits.', $invoiceNumber, $maxLength),
            'ERR.crmInvoiceNumberTooLong',
            [$invoiceNumber, $maxLength],
        );
    }

    public function getTranslationKey(): string
    {
        return $this->translationKey;
    }

    /**
     * @return array<int, string|int>
     */
    public function getTranslationParameters(): array
    {
        return $this->translationParameters;
    }
}
