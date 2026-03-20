<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class ApprovalAnalyticsExport implements WithMultipleSheets
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Summary Sheet
        $sheets[] = new ApprovalSummarySheet($this->data);

        // Pending Traders Sheet
        if (isset($this->data['pending_traders']) && $this->data['pending_traders']->count() > 0) {
            $sheets[] = new PendingTradersSheet($this->data['pending_traders']);
        }

        // Pending Products Sheet
        if (isset($this->data['pending_products']) && $this->data['pending_products']->count() > 0) {
            $sheets[] = new PendingProductsSheet($this->data['pending_products']);
        }

        // Pending POs Sheet
        if (isset($this->data['pending_pos']) && $this->data['pending_pos']->count() > 0) {
            $sheets[] = new PendingPOsSheet($this->data['pending_pos']);
        }

        return $sheets;
    }
}

class ApprovalSummarySheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $summary = new Collection();

        // Average Approval Times
        $summary->push([
            'Metric' => 'Trader Registration - Avg Time (hours)',
            'Value' => $this->data['trader_approval_time']['avg_hours'] ?? 0,
        ]);
        $summary->push([
            'Metric' => 'Trader Registration - Avg Time (days)',
            'Value' => $this->data['trader_approval_time']['avg_days'] ?? 0,
        ]);
        $summary->push([
            'Metric' => 'Trader Registration - Total Approved',
            'Value' => $this->data['trader_approval_time']['total_approved'] ?? 0,
        ]);
        $summary->push(['Metric' => '', 'Value' => '']); // Empty row

        $summary->push([
            'Metric' => 'Product Listing - Avg Time (hours)',
            'Value' => $this->data['product_approval_time']['avg_hours'] ?? 0,
        ]);
        $summary->push([
            'Metric' => 'Product Listing - Avg Time (days)',
            'Value' => $this->data['product_approval_time']['avg_days'] ?? 0,
        ]);
        $summary->push([
            'Metric' => 'Product Listing - Total Approved',
            'Value' => $this->data['product_approval_time']['total_approved'] ?? 0,
        ]);
        $summary->push(['Metric' => '', 'Value' => '']); // Empty row

        $summary->push([
            'Metric' => 'Provisional PO - Avg Time (hours)',
            'Value' => $this->data['po_approval_time']['avg_hours'] ?? 0,
        ]);
        $summary->push([
            'Metric' => 'Provisional PO - Avg Time (days)',
            'Value' => $this->data['po_approval_time']['avg_days'] ?? 0,
        ]);
        $summary->push([
            'Metric' => 'Provisional PO - Total Approved',
            'Value' => $this->data['po_approval_time']['total_approved'] ?? 0,
        ]);
        $summary->push(['Metric' => '', 'Value' => '']); // Empty row

        // Approval Counts
        if (isset($this->data['approval_counts'])) {
            $counts = $this->data['approval_counts'];
            
            $summary->push(['Metric' => 'Trader Approvals - Approved', 'Value' => $counts['traders']['approved'] ?? 0]);
            $summary->push(['Metric' => 'Trader Approvals - Pending', 'Value' => $counts['traders']['pending'] ?? 0]);
            $summary->push(['Metric' => 'Trader Approvals - Rejected', 'Value' => $counts['traders']['rejected'] ?? 0]);
            $summary->push(['Metric' => '', 'Value' => '']); // Empty row

            $summary->push(['Metric' => 'Product Approvals - Approved', 'Value' => $counts['products']['approved'] ?? 0]);
            $summary->push(['Metric' => 'Product Approvals - Pending', 'Value' => $counts['products']['pending'] ?? 0]);
            $summary->push(['Metric' => 'Product Approvals - Rejected', 'Value' => $counts['products']['rejected'] ?? 0]);
            $summary->push(['Metric' => '', 'Value' => '']); // Empty row

            $summary->push(['Metric' => 'PO Approvals - Approved', 'Value' => $counts['pos']['approved'] ?? 0]);
            $summary->push(['Metric' => 'PO Approvals - Pending', 'Value' => $counts['pos']['pending'] ?? 0]);
            $summary->push(['Metric' => 'PO Approvals - Rejected', 'Value' => $counts['pos']['rejected'] ?? 0]);
        }

        return $summary;
    }

    public function headings(): array
    {
        return ['Metric', 'Value'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E2E8F0']
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Summary';
    }
}

class PendingTradersSheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected $traders;

    public function __construct($traders)
    {
        $this->traders = $traders;
    }

    public function collection()
    {
        return $this->traders->map(function ($trader) {
            return [
                'Trader ID' => $trader->trader_id,
                'Name' => $trader->trader_name,
                'Email' => $trader->email,
                'Type' => $trader->user_type_name,
                'Submitted Date' => $trader->created_at->format('Y-m-d H:i:s'),
                'Pending Hours' => round($trader->pending_hours, 2),
                'Pending Days' => round($trader->pending_hours / 24, 1),
            ];
        });
    }

    public function headings(): array
    {
        return ['Trader ID', 'Name', 'Email', 'Type', 'Submitted Date', 'Pending Hours', 'Pending Days'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FEF3C7']
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Pending Traders';
    }
}

class PendingProductsSheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected $products;

    public function __construct($products)
    {
        $this->products = $products;
    }

    public function collection()
    {
        return $this->products->map(function ($product) {
            return [
                'Product Code' => $product->product_code,
                'Product Name' => $product->product_name,
                'Seller' => $product->trader->trader_name ?? 'N/A',
                'Category' => $product->category->category_name ?? 'N/A',
                'Submitted Date' => $product->created_at->format('Y-m-d H:i:s'),
                'Pending Hours' => round($product->pending_hours, 2),
                'Pending Days' => round($product->pending_hours / 24, 1),
            ];
        });
    }

    public function headings(): array
    {
        return ['Product Code', 'Product Name', 'Seller', 'Category', 'Submitted Date', 'Pending Hours', 'Pending Days'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FEF3C7']
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Pending Products';
    }
}

class PendingPOsSheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected $pos;

    public function __construct($pos)
    {
        $this->pos = $pos;
    }

    public function collection()
    {
        return $this->pos->map(function ($po) {
            return [
                'PO Number' => $po->po_number,
                'Buyer' => $po->buyer->trader_name ?? 'N/A',
                'Amount' => $po->total_amount,
                'Submitted Date' => $po->created_at->format('Y-m-d H:i:s'),
                'Pending Hours' => round($po->pending_hours, 2),
                'Pending Days' => round($po->pending_hours / 24, 1),
            ];
        });
    }

    public function headings(): array
    {
        return ['PO Number', 'Buyer', 'Amount', 'Submitted Date', 'Pending Hours', 'Pending Days'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FEF3C7']
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Pending POs';
    }
}
