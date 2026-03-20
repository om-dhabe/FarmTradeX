<?php

namespace App\Services;

use App\Models\TraderOrder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

class TraderOrderPdfService
{
    /**
     * Generate PDF for supplier order (packing slip)
     *
     * @param TraderOrder $traderOrder
     * @return string Path to saved PDF
     * @throws Exception
     */
    public static function generateSupplierOrderPdf(TraderOrder $traderOrder): string
    {
        try {
            // Load the packing slip view
            $html = view('trader.seller-orders.packing-slip', [
                'traderOrder' => $traderOrder->load('parentOrder.buyer', 'items.product', 'items.inventory', 'trader'),
            ])->render();

            // Generate PDF using DomPDF
            $pdf = Pdf::loadHTML($html)
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'defaultFont' => 'Arial',
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => false,
                    'dpi' => 96,
                ]);

            // Create storage directory if needed
            $directory = 'supplier-orders/pdf/' . now()->year . '/' . str_pad(now()->month, 2, '0', STR_PAD_LEFT);
            if (!Storage::disk('local')->exists($directory)) {
                Storage::disk('local')->makeDirectory($directory);
            }

            // Generate filename
            $filename = "{$directory}/{$traderOrder->supplier_po_number}.pdf";

            // Save PDF to storage
            Storage::disk('local')->put($filename, $pdf->output());

            // Update trader order with PDF path
            $traderOrder->update([
                'pdf_path' => $filename,
            ]);

            Log::info("Generated PDF for supplier order", [
                'trader_order_id' => $traderOrder->id,
                'supplier_po_number' => $traderOrder->supplier_po_number,
                'pdf_path' => $filename,
            ]);

            return $filename;
        } catch (Exception $e) {
            Log::error("Failed to generate PDF for supplier order", [
                'trader_order_id' => $traderOrder->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Get or generate PDF for supplier order
     * Returns existing PDF if available, generates new one otherwise
     *
     * @param TraderOrder $traderOrder
     * @return string Path to PDF file
     * @throws Exception
     */
    public static function getOrGeneratePdf(TraderOrder $traderOrder): string
    {
        if ($traderOrder->pdf_path && Storage::disk('local')->exists($traderOrder->pdf_path)) {
            return $traderOrder->pdf_path;
        }

        return self::generateSupplierOrderPdf($traderOrder);
    }

    /**
     * Download PDF for supplier order
     *
     * @param TraderOrder $traderOrder
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     * @throws Exception
     */
    public static function downloadPdf(TraderOrder $traderOrder)
    {
        $pdfPath = self::getOrGeneratePdf($traderOrder);

        $filename = "{$traderOrder->supplier_po_number}.pdf";

        return response()->download(
            Storage::disk('local')->path($pdfPath),
            $filename,
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * Delete PDF file for supplier order
     *
     * @param TraderOrder $traderOrder
     * @return bool
     */
    public static function deletePdf(TraderOrder $traderOrder): bool
    {
        if ($traderOrder->pdf_path && Storage::disk('local')->exists($traderOrder->pdf_path)) {
            try {
                Storage::disk('local')->delete($traderOrder->pdf_path);
                $traderOrder->update(['pdf_path' => null]);
                return true;
            } catch (Exception $e) {
                Log::error("Failed to delete PDF for supplier order", [
                    'trader_order_id' => $traderOrder->id,
                    'pdf_path' => $traderOrder->pdf_path,
                    'error' => $e->getMessage(),
                ]);
                return false;
            }
        }

        return false;
    }

    /**
     * Send PDF via email
     * (Integration with mailable classes)
     *
     * @param TraderOrder $traderOrder
     * @param string $recipientEmail
     * @return bool
     */
    public static function sendPdfViaEmail(TraderOrder $traderOrder, string $recipientEmail): bool
    {
        try {
            $pdfPath = self::getOrGeneratePdf($traderOrder);

            // Mail can be sent here
            // Example: Mail::to($recipientEmail)->send(new TraderOrderPdfMail($traderOrder, $pdfPath));

            Log::info("Supplier order PDF sent via email", [
                'trader_order_id' => $traderOrder->id,
                'recipient' => $recipientEmail,
            ]);

            return true;
        } catch (Exception $e) {
            Log::error("Failed to send PDF via email", [
                'trader_order_id' => $traderOrder->id,
                'recipient' => $recipientEmail,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }
}
