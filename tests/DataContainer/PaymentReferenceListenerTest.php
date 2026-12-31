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

namespace Markocupic\ContaoCrmBundle\Tests\DataContainer;

use Contao\DataContainer;
use Doctrine\DBAL\Connection;
use Markocupic\ContaoCrmBundle\DataContainer\PaymentReferenceListener;
use Markocupic\ContaoCrmBundle\QrCodeBill\QrInvoiceGenerator;
use PHPUnit\Framework\TestCase;

class PaymentReferenceListenerTest extends TestCase
{
    public function testReturnsTheReferenceOfTheInvoiceNumber(): void
    {
        $listener = $this->createListener($this->createMock(Connection::class));

        $this->assertSame('RF511122026', $listener->getPaymentReference('1-12/2026'));
    }

    public function testReturnsAnEmptyStringIfTheInvoiceNumberCanNotBeUsed(): void
    {
        $listener = $this->createListener($this->createMock(Connection::class));

        $this->assertSame('', $listener->getPaymentReference(''));
        $this->assertSame('', $listener->getPaymentReference('1234567890-1234567890-12'));
    }

    public function testStoresTheReferenceWhenTheServiceIsSaved(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection
            ->method('fetchOne')
            ->willReturn('1-12/2026')
        ;

        $connection
            ->expects($this->once())
            ->method('update')
            ->with('tl_crm_service', ['paymentReference' => 'RF511122026'], ['id' => 1209])
        ;

        $this->createListener($connection)->storePaymentReference($this->createDataContainer(1209));
    }

    public function testRemovesTheReferenceIfTheInvoiceNumberIsEmpty(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection
            ->method('fetchOne')
            ->willReturn('')
        ;

        $connection
            ->expects($this->once())
            ->method('update')
            ->with('tl_crm_service', ['paymentReference' => ''], ['id' => 1209])
        ;

        $this->createListener($connection)->storePaymentReference($this->createDataContainer(1209));
    }

    public function testShowsTheReferenceOfTheStoredInvoiceNumber(): void
    {
        $dc = $this->createDataContainer(1209);
        $dc
            ->method('getCurrentRecord')
            ->willReturn(['id' => 1209, 'invoiceNumber' => '1-12/2026', 'paymentReference' => ''])
        ;

        $listener = $this->createListener($this->createMock(Connection::class));

        // The stored value is ignored: the reference always belongs to the invoice number
        $this->assertSame('RF511122026', $listener->loadPaymentReference('', $dc));
        $this->assertSame('RF511122026', $listener->loadPaymentReference('outdated', $dc));
    }

    private function createListener(Connection $connection): PaymentReferenceListener
    {
        return new PaymentReferenceListener($connection, new QrInvoiceGenerator(sys_get_temp_dir()));
    }

    /**
     * @return DataContainer&\PHPUnit\Framework\MockObject\MockObject
     */
    private function createDataContainer(int $id): DataContainer
    {
        $dc = $this->createMock(DataContainer::class);
        $dc
            ->method('__get')
            ->willReturnCallback(static fn (string $key): mixed => 'id' === $key ? $id : null)
        ;

        return $dc;
    }
}
