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

use Markocupic\ContaoCrmBundle\Invoice\Exception\InvalidQrBillDataException;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Builds the message for the back end user from the violations of the Swiss QR bill:
 * which value of the company, the customer or the service is missing or invalid?
 */
class QrBillViolationFormatter
{
    public function __construct(
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function format(InvalidQrBillDataException $exception): string
    {
        $items = [];

        foreach ($exception->getViolations() as $violation) {
            $items[] = \sprintf('%s (%s)', $this->getFieldLabel($violation['path']), $violation['message']);
        }

        return $this->translator->trans('ERR.crmQrBillDataInvalid', [implode('; ', array_unique($items))], 'contao_default');
    }

    /**
     * "ultimateDebtor.country" becomes "Kunde: Land". Unknown properties are shown as they are.
     */
    private function getFieldLabel(string $path): string
    {
        $key = 'ERR.crmQrBillField_'.str_replace('.', '_', $path);
        $label = $this->translator->trans($key, [], 'contao_default');

        return $label === $key || '' === $label ? $path : $label;
    }
}
