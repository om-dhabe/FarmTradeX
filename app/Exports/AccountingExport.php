<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Illuminate\Support\Collection;

class AccountingExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    protected $transactions;
    protected $filters;
    protected $rowNumber = 1;

    public function __construct(Collection $transactions, array $filters = [])
    {
        $this->transactions = $transactions;
        $this->filters = $filters;
    }

    public function collection()
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'Date',
            'Transaction ID',
            'Order Number',
            'Buyer Name',
            'Buyer Email',
            'Seller Name',
            'Seller Email',
            'Description',
            'Debit (₹)',
            'Credit (₹)',
            'Amount (₹)',
            'Commission (₹)',
            'Tax (₹)',
            'Net Amount (₹)',
            'Payment Status',
            'Transaction Type',
            'Reference Number',
        ];
    }

    public function map($transaction): array
    {
        $this->rowNumber++;
        
        // Determine debit/credit based on transaction type
        $debit = 0;
        $credit = 0;
        
        if ($transaction->transaction_type === 'payment_received') {
            $debit = $transaction->amount;
        } else {
            $credit = $transaction->amount;
        }

        return [
            $transaction->transaction_date ? $transaction->transaction_date->format('d-m-Y') : '',
            $transaction->transaction_id ?? '',
            $transaction->order_number ?? '',
            $transaction->buyer_name ?? '',
            $transaction->buyer_email ?? '',
            $transaction->seller_name ?? '',
            $transaction->seller_email ?? '',
            $transaction->description ?? '',
            $debit,
            $credit,
            $transaction->amount ?? 0,
            $transaction->commission ?? 0,
            $transaction->tax ?? 0,
            $transaction->net_amount ?? 0,
            $transaction->payment_status ?? '',
            $transaction->transaction_type ?? '',
            $transaction->reference_number ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header row styling
        $sheet->getStyle('A1:Q1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Add borders to all cells
        $lastRow = $this->rowNumber;
        $sheet->getStyle('A1:Q' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Format currency columns
        $currencyColumns = ['I', 'J', 'K', 'L', 'M', 'N'];
        foreach ($currencyColumns as $col) {
            $sheet->getStyle($col . '2:' . $col . $lastRow)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        }

        // Add summary row
        $summaryRow = $lastRow + 2;
        $sheet->setCellValue('H' . $summaryRow, 'TOTALS:');
        $sheet->setCellValue('I' . $summaryRow, '=SUM(I2:I' . $lastRow . ')');
        $sheet->setCellValue('J' . $summaryRow, '=SUM(J2:J' . $lastRow . ')');
        $sheet->setCellValue('K' . $summaryRow, '=SUM(K2:K' . $lastRow . ')');
        $sheet->setCellValue('L' . $summaryRow, '=SUM(L2:L' . $lastRow . ')');
        $sheet->setCellValue('M' . $summaryRow, '=SUM(M2:M' . $lastRow . ')');
        $sheet->setCellValue('N' . $summaryRow, '=SUM(N2:N' . $lastRow . ')');

        // Style summary row
        $sheet->getStyle('H' . $summaryRow . ':N' . $summaryRow)->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E7E6E6'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                ],
            ],
        ]);

        // Format summary currency columns
        foreach ($currencyColumns as $col) {
            $sheet->getStyle($col . $summaryRow)
                ->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        }

        // Add metadata at the top
        if (!empty($this->filters)) {
            $metadataRow = $lastRow + 4;
            $sheet->setCellValue('A' . $metadataRow, 'Report Generated: ' . now()->format('d-m-Y H:i:s'));
            
            if (isset($this->filters['from_date'])) {
                $metadataRow++;
                $sheet->setCellValue('A' . $metadataRow, 'From Date: ' . $this->filters['from_date']);
            }
            
            if (isset($this->filters['to_date'])) {
                $metadataRow++;
                $sheet->setCellValue('A' . $metadataRow, 'To Date: ' . $this->filters['to_date']);
            }
            
            if (isset($this->filters['transaction_type'])) {
                $metadataRow++;
                $sheet->setCellValue('A' . $metadataRow, 'Transaction Type: ' . $this->filters['transaction_type']);
            }
        }

        return [];
    }

    public function title(): string
    {
        return 'Accounting Data';
    }
}
