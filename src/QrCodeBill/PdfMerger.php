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

namespace Markocupic\ContaoCrmBundle\QrCodeBill;

use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\CrossReference\CrossReferenceException;

/**
 * Merges PDF files into one file (e.g. the invoice and the Swiss QR bill).
 *
 * Every page is imported with FPDI and keeps its size and orientation.
 */
class PdfMerger
{
    /**
     * @param list<string> $files Absolute paths of the PDF files in the order they are merged
     *
     * @throws \RuntimeException if a file can not be read or the target file can not be written
     */
    public function merge(array $files, string $targetPath): \SplFileInfo
    {
        $pdf = new Fpdi();

        // Keep the pages exactly as they are
        $pdf->SetAutoPageBreak(false);

        foreach ($files as $file) {
            if (!is_file($file) || !is_readable($file)) {
                throw new \RuntimeException(\sprintf('Failed merging PDFs: The file "%s" does not exist or is not readable.', $file));
            }

            try {
                $pageCount = $pdf->setSourceFile($file);

                for ($pageNo = 1; $pageNo <= $pageCount; ++$pageNo) {
                    $template = $pdf->importPage($pageNo);
                    $size = $pdf->getTemplateSize($template);

                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($template);
                }
            } catch (CrossReferenceException $e) {
                // The free FPDI parser does not support compressed cross-reference streams (PDF 1.5 and newer)
                if (CrossReferenceException::COMPRESSED_XREF === $e->getCode()) {
                    throw new \RuntimeException(\sprintf('Failed merging PDFs: The file "%s" uses a compression that is not supported (cross-reference stream). Export the file as PDF 1.4.', basename($file)), 0, $e);
                }

                throw new \RuntimeException(\sprintf('Failed merging PDFs: The file "%s" can not be read.', basename($file)), 0, $e);
            }
        }

        if (false === file_put_contents($targetPath, $pdf->Output('S'))) {
            throw new \RuntimeException(\sprintf('Failed merging PDFs: The file "%s" can not be written.', $targetPath));
        }

        return new \SplFileInfo($targetPath);
    }
}
