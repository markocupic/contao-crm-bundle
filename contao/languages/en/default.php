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
$GLOBALS['TL_LANG']['ERR']['crmQrBillDataInvalid'] = 'Die Rechnung konnte nicht erstellt werden: Für den QR-Einzahlungsschein fehlen Angaben oder sie sind ungültig. Bitte prüfen Sie: %s';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_creditor_name'] = 'Firma: Name';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_creditor_street'] = 'Firma: Strasse';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_creditor_buildingNumber'] = 'Firma: Hausnummer';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_creditor_postalCode'] = 'Firma: PLZ';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_creditor_city'] = 'Firma: Ort';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_creditor_country'] = 'Firma: Land';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_creditorInformation_iban'] = 'Firma: IBAN';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_ultimateDebtor_name'] = 'Kunde: Firma';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_ultimateDebtor_street'] = 'Kunde: Strasse';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_ultimateDebtor_buildingNumber'] = 'Kunde: Hausnummer';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_ultimateDebtor_postalCode'] = 'Kunde: PLZ';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_ultimateDebtor_city'] = 'Kunde: Ort';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_ultimateDebtor_country'] = 'Kunde: Land';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_paymentAmountInformation_amount'] = 'Leistung: Preis';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_paymentAmountInformation_currency'] = 'Leistung: Währung';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_paymentReference_reference'] = 'Leistung: Rechnungsnummer';
$GLOBALS['TL_LANG']['ERR']['crmQrBillField_additionalInformation_message'] = 'Leistung: Titel';
