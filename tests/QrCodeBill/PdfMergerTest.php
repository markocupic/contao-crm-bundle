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

namespace Markocupic\ContaoCrmBundle\Tests\QrCodeBill;

use Markocupic\ContaoCrmBundle\QrCodeBill\PdfMerger;
use PHPUnit\Framework\TestCase;
use setasign\Fpdi\Fpdi;

class PdfMergerTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempDir = sys_get_temp_dir().'/contao-crm-bundle-pdf-merger-'.bin2hex(random_bytes(6));

        mkdir($this->tempDir);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->tempDir.'/*') ?: []);
        rmdir($this->tempDir);

        parent::tearDown();
    }

    public function testMergesTheFilesInTheGivenOrder(): void
    {
        $invoice = $this->createPdf('invoice.pdf', 2);
        $qrBill = $this->createPdf('qr-bill.pdf', 1);

        $target = $this->tempDir.'/merged.pdf';

        $file = (new PdfMerger())->merge([$invoice, $qrBill], $target);

        $this->assertSame($target, $file->getPathname());
        $this->assertStringStartsWith('%PDF-', (string) file_get_contents($target));
        $this->assertSame(3, $this->countPages($target));
    }

    public function testKeepsTheSizeAndTheOrientationOfThePages(): void
    {
        $portrait = $this->createPdf('portrait.pdf', 1, 'P', 'A4');
        $landscape = $this->createPdf('landscape.pdf', 1, 'L', 'A5');

        $target = $this->tempDir.'/merged.pdf';

        (new PdfMerger())->merge([$portrait, $landscape], $target);

        $pdf = new Fpdi();
        $pdf->setSourceFile($target);

        $first = $pdf->getTemplateSize($pdf->importPage(1));
        $second = $pdf->getTemplateSize($pdf->importPage(2));

        // A4 portrait
        $this->assertSame('P', $first['orientation']);
        $this->assertEqualsWithDelta(210, $first['width'], 0.1);
        $this->assertEqualsWithDelta(297, $first['height'], 0.1);

        // A5 landscape
        $this->assertSame('L', $second['orientation']);
        $this->assertEqualsWithDelta(210, $second['width'], 0.1);
        $this->assertEqualsWithDelta(148.5, $second['height'], 0.1);
    }

    public function testThrowsAnExceptionIfAFileDoesNotExist(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('does not exist or is not readable');

        (new PdfMerger())->merge([$this->tempDir.'/missing.pdf'], $this->tempDir.'/merged.pdf');
    }

    /**
     * The free FPDI parser can not read PDF files with a compressed cross-reference stream.
     */
    public function testThrowsAHelpfulExceptionIfTheCompressionIsNotSupported(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('compressed-xref.pdf');

        (new PdfMerger())->merge([__DIR__.'/../Fixtures/compressed-xref.pdf'], $this->tempDir.'/merged.pdf');
    }

    private function createPdf(string $name, int $pages, string $orientation = 'P', string $size = 'A4'): string
    {
        $pdf = new \FPDF($orientation, 'mm', $size);
        $pdf->SetFont('Arial', '', 12);

        for ($i = 1; $i <= $pages; ++$i) {
            $pdf->AddPage();
            $pdf->Cell(0, 10, $name.' page '.$i);
        }

        $path = $this->tempDir.'/'.$name;
        $pdf->Output('F', $path);

        return $path;
    }

    private function countPages(string $path): int
    {
        return (new Fpdi())->setSourceFile($path);
    }
}
