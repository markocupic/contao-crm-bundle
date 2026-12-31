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
 * The data for the Swiss QR bill is incomplete or invalid
 * (e.g. the postal code of the customer or the IBAN of the company is missing).
 */
class InvalidQrBillDataException extends \RuntimeException
{
    /**
     * @param list<array{path: string, message: string}> $violations
     */
    private function __construct(
        string $message,
        private readonly array $violations,
    ) {
        parent::__construct($message);
    }

    /**
     * @param list<array{path: string, message: string}> $violations
     */
    public static function fromViolations(array $violations): self
    {
        $lines = array_map(static fn (array $violation): string => $violation['path'].': '.$violation['message'], $violations);

        return new self('Invalid data for the Swiss QR bill: '.implode(' | ', $lines), $violations);
    }

    /**
     * The property path (e.g. "ultimateDebtor.country") and the message of every violation.
     *
     * @return list<array{path: string, message: string}>
     */
    public function getViolations(): array
    {
        return $this->violations;
    }
}
