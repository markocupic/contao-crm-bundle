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

/*
 * Miscellaneous
 */
$GLOBALS['TL_LANG']['MSC']['expense'] = 'Aufwand';
$GLOBALS['TL_LANG']['MSC']['projectPrice'] = 'Preis';
$GLOBALS['TL_LANG']['MSC']['invoiceNumber'] = 'Rechnungsnummer';
$GLOBALS['TL_LANG']['MSC']['projectId'] = 'Auftragsnummer';
$GLOBALS['TL_LANG']['MSC']['customerId'] = 'Kundennummer';
$GLOBALS['TL_LANG']['MSC']['projectPrice'] = 'Preis';

/*
 * Errors
 */
$GLOBALS['TL_LANG']['ERR']['crmInvoiceNumberMissing'] = 'Die Rechnung konnte nicht erstellt werden: Für den QR-Einzahlungsschein wird eine Rechnungsnummer benötigt. Bitte tragen Sie bei dieser Leistung eine Rechnungsnummer ein.';
$GLOBALS['TL_LANG']['ERR']['crmInvoiceNumberTooLong'] = 'Die Rechnung konnte nicht erstellt werden: Die Rechnungsnummer "%s" ist für den QR-Einzahlungsschein zu lang. Sie darf höchstens %d Buchstaben und Ziffern enthalten.';
