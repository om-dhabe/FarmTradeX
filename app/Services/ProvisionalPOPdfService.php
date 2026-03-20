<?php

namespace App\Services;

use App\Models\ProvisionalPO;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProvisionalPOPdfService
{
    /**
     * Generate PDF for provisional PO
     *
     * @param ProvisionalPO $provisionalPO
     * @return string PDF file path relative to storage/app/public
     */
    public function generatePdf(ProvisionalPO $provisionalPO): string
    {
        // Ensure provisional PO has items
        if ($provisionalPO->items->isEmpty()) {
            throw new \Exception('Cannot generate PDF for provisional PO without items');
        }

        // Generate PDF filename
        $filename = $this->generatePdfFilename($provisionalPO);

        // Prepare data for view
        $data = $this->preparePdfData($provisionalPO);

        // Render HTML from view
        $html = view('provisional-po.pdf-template', $data)->render();

        // Generate PDF
        $pdfPath = $this->savePdf($html, $filename);

        // Update provisional PO with PDF details
        $provisionalPO->update([
            'pdf_filename' => $filename,
            'pdf_path' => $pdfPath,
        ]);

        return $pdfPath;
    }

    /**
     * Generate unique PDF filename
     */
    protected function generatePdfFilename(ProvisionalPO $provisionalPO): string
    {
        $poNumber = Str::slug($provisionalPO->po_number);
        $timestamp = now()->format('YmdHis');
        return "provisional-po-{$poNumber}-{$timestamp}.pdf";
    }

    /**
     * Prepare data for PDF view
     */
    protected function preparePdfData(ProvisionalPO $provisionalPO): array
    {
        // Load relationships
        $provisionalPO->load(['buyer', 'items.trader', 'items.product']);

        // Group items by trader
        $itemsByTrader = $provisionalPO->items->groupBy('trader_id')->map(function ($items, $traderId) {
            $trader = $items->first()->trader;
            $traderTotal = $items->sum('total');
            $traderSubtotal = $items->sum('subtotal');
            $traderTax = $items->sum('tax_amount');

            return [
                'trader' => $trader,
                'items' => $items,
                'subtotal' => $traderSubtotal,
                'tax' => $traderTax,
                'total' => $traderTotal,
            ];
        });

        return [
            'provisionalPO' => $provisionalPO,
            'buyer' => $provisionalPO->buyer,
            'buyerDetails' => $provisionalPO->buyer_details,
            'billingAddress' => $provisionalPO->billing_address,
            'shippingAddress' => $provisionalPO->shipping_address,
            'statutoryDetails' => $provisionalPO->statutory_details,
            'itemsByTrader' => $itemsByTrader,
            'generatedAt' => now(),
        ];
    }

    /**
     * Save PDF to storage
     *
     * @param string $html
     * @param string $filename
     * @return string File path relative to storage/app/public
     * @throws \Exception
     */
    protected function savePdf(string $html, string $filename): string
    {
        // Create directory if it doesn't exist
        $directory = 'provisional-pos/' . now()->format('Y/m');
        Storage::disk('public')->makeDirectory($directory);

        // Full path for PDF
        $relativePath = $directory . '/' . $filename;
        $fullPath = storage_path('app/public/' . $relativePath);

        // Generate PDF using DomPDF
        try {
            Pdf::loadHTML($html)
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'defaultFont' => 'Arial',
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => false,
                    'dpi' => 96,
                ])
                ->save($fullPath);
        } catch (\Exception $e) {
            throw new \Exception('PDF generation failed: ' . $e->getMessage());
        }

        return $relativePath;
    }

    /**
     * Get PDF download response
     */
    public function downloadPdf(ProvisionalPO $provisionalPO)
    {
        // Generate PDF if it doesn't exist
        if (!$provisionalPO->pdf_path) {
            try {
                $this->generatePdf($provisionalPO);
                $provisionalPO->refresh(); // Reload to get updated pdf_path
            } catch (\Exception $e) {
                throw new \Exception('Failed to generate PDF: ' . $e->getMessage());
            }
        }

        $fullPath = storage_path('app/public/' . $provisionalPO->pdf_path);

        if (!file_exists($fullPath)) {
            throw new \Exception('PDF file not found');
        }

        return response()->download($fullPath, $provisionalPO->pdf_filename);
    }

    /**
     * Get PDF inline view response (opens in browser)
     */
    public function viewPdf(ProvisionalPO $provisionalPO)
    {
        // Generate PDF if it doesn't exist
        if (!$provisionalPO->pdf_path) {
            try {
                $this->generatePdf($provisionalPO);
                $provisionalPO->refresh(); // Reload to get updated pdf_path
            } catch (\Exception $e) {
                throw new \Exception('Failed to generate PDF: ' . $e->getMessage());
            }
        }

        $fullPath = storage_path('app/public/' . $provisionalPO->pdf_path);

        if (!file_exists($fullPath)) {
            throw new \Exception('PDF file not found');
        }

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $provisionalPO->pdf_filename . '"',
        ]);
    }

    /**
     * Delete PDF file from storage
     */
    public function deletePdf(ProvisionalPO $provisionalPO): bool
    {
        if (!$provisionalPO->pdf_path) {
            return false;
        }

        return Storage::disk('public')->delete($provisionalPO->pdf_path);
    }

    /**
     * Regenerate PDF for existing provisional PO
     */
    public function regeneratePdf(ProvisionalPO $provisionalPO): string
    {
        // Delete old PDF if exists
        if ($provisionalPO->pdf_path) {
            $this->deletePdf($provisionalPO);
        }

        // Generate new PDF
        return $this->generatePdf($provisionalPO);
    }
}
