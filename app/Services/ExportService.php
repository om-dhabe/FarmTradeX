<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ExportService
{
    /**
     * Export data to specified format
     */
    public function export(Collection $data, string $format, string $filename, array $headers = [], array $metadata = []): string
    {
        return match (strtolower($format)) {
            'csv' => $this->exportToCsv($data, $filename, $headers, $metadata),
            'excel', 'xlsx' => $this->exportToExcel($data, $filename, $headers, $metadata),
            'pdf' => $this->exportToPdf($data, $filename, $headers, $metadata),
            default => throw new \InvalidArgumentException("Unsupported export format: {$format}"),
        };
    }

    /**
     * Export to CSV with proper encoding
     */
    protected function exportToCsv(Collection $data, string $filename, array $headers, array $metadata): string
    {
        $path = config('reports.export_storage_path') . '/' . $filename . '.csv';
        
        $csv = fopen('php://temp', 'r+');
        
        // Add BOM for UTF-8 encoding (helps Excel recognize UTF-8)
        fprintf($csv, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Add metadata as comments
        if (!empty($metadata)) {
            fputcsv($csv, ['# Export Metadata']);
            foreach ($metadata as $key => $value) {
                fputcsv($csv, ["# {$key}: {$value}"]);
            }
            fputcsv($csv, []); // Empty line
        }
        
        // Add headers
        if (!empty($headers)) {
            fputcsv($csv, $headers);
        } elseif ($data->isNotEmpty()) {
            $firstRow = $data->first();
            fputcsv($csv, array_keys(is_array($firstRow) ? $firstRow : (array) $firstRow));
        }
        
        // Add data with proper encoding
        foreach ($data as $row) {
            $rowArray = is_array($row) ? $row : (array) $row;
            // Ensure all values are properly encoded
            $encodedRow = array_map(function($value) {
                if (is_null($value)) {
                    return '';
                }
                return mb_convert_encoding((string) $value, 'UTF-8', 'UTF-8');
            }, $rowArray);
            fputcsv($csv, $encodedRow);
        }
        
        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);
        
        Storage::put($path, $content);
        
        return $path;
    }

    /**
     * Export to Excel with formatting and styling
     */
    protected function exportToExcel(Collection $data, string $filename, array $headers, array $metadata): string
    {
        $path = config('reports.export_storage_path') . '/' . $filename . '.xlsx';
        
        $export = new class($data, $headers, $metadata, $filename) implements 
            \Maatwebsite\Excel\Concerns\FromCollection,
            \Maatwebsite\Excel\Concerns\WithHeadings,
            \Maatwebsite\Excel\Concerns\WithStyles,
            \Maatwebsite\Excel\Concerns\ShouldAutoSize,
            \Maatwebsite\Excel\Concerns\WithTitle,
            \Maatwebsite\Excel\Concerns\WithEvents
        {
            protected $data;
            protected $headers;
            protected $metadata;
            protected $filename;

            public function __construct($data, $headers, $metadata, $filename)
            {
                $this->data = $data;
                $this->headers = $headers;
                $this->metadata = $metadata;
                $this->filename = $filename;
            }

            public function collection()
            {
                return $this->data;
            }

            public function headings(): array
            {
                $firstRow = $this->data->first();
                return $this->headers ?: ($this->data->isNotEmpty() ? array_keys(is_array($firstRow) ? $firstRow : (array) $firstRow) : []);
            }

            public function title(): string
            {
                return substr($this->filename, 0, 31); // Excel sheet name limit
            }

            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet)
            {
                $styles = [
                    // Header row styling
                    1 => [
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => '1F2937'],
                            'size' => 11,
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'E5E7EB'],
                        ],
                        'borders' => [
                            'bottom' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                                'color' => ['rgb' => '9CA3AF'],
                            ],
                        ],
                    ],
                ];

                return $styles;
            }

            public function registerEvents(): array
            {
                return [
                    \Maatwebsite\Excel\Events\AfterSheet::class => function(\Maatwebsite\Excel\Events\AfterSheet $event) {
                        $sheet = $event->sheet->getDelegate();
                        
                        // Add metadata at the top if present
                        if (!empty($this->metadata)) {
                            $metadataRowCount = count($this->metadata) + 2;
                            $sheet->insertNewRowBefore(1, $metadataRowCount);
                            
                            $row = 1;
                            $sheet->setCellValue('A' . $row, 'Export Information');
                            $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setSize(12);
                            $row++;
                            
                            foreach ($this->metadata as $key => $value) {
                                $sheet->setCellValue('A' . $row, $key . ':');
                                $sheet->setCellValue('B' . $row, $value);
                                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
                                $row++;
                            }
                            
                            // Add empty row
                            $row++;
                        }
                        
                        // Apply borders to data range
                        $highestRow = $sheet->getHighestRow();
                        $highestColumn = $sheet->getHighestColumn();
                        $dataRange = 'A1:' . $highestColumn . $highestRow;
                        
                        $sheet->getStyle($dataRange)->applyFromArray([
                            'borders' => [
                                'allBorders' => [
                                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                                    'color' => ['rgb' => 'D1D5DB'],
                                ],
                            ],
                        ]);
                        
                        // Freeze header row
                        $sheet->freezePane('A2');
                    },
                ];
            }
        };
        
        Excel::store($export, $path);
        
        return $path;
    }

    /**
     * Export to PDF with headers and footers
     */
    protected function exportToPdf(Collection $data, string $filename, array $headers, array $metadata): string
    {
        $path = config('reports.export_storage_path') . '/' . $filename . '.pdf';
        
        // Prepare headers
        $firstRow = $data->first();
        $pdfHeaders = $headers ?: ($data->isNotEmpty() ? array_keys(is_array($firstRow) ? $firstRow : (array) $firstRow) : []);
        
        // Add generation metadata
        $pdfMetadata = array_merge([
            'Generated On' => now()->format('d-m-Y H:i:s'),
            'Report Name' => str_replace('_', ' ', ucwords($filename, '_')),
        ], $metadata);
        
        $html = view('admin.reports.exports.pdf-template', [
            'data' => $data,
            'headers' => $pdfHeaders,
            'metadata' => $pdfMetadata,
            'title' => str_replace('_', ' ', ucwords($filename, '_')),
            'filename' => $filename,
        ])->render();
        
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('a4', 'landscape');
        
        // Set PDF options for better rendering
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif',
        ]);
        
        Storage::put($path, $pdf->output());
        
        return $path;
    }

    /**
     * Get download URL for exported file
     */
    public function getDownloadUrl(string $path): string
    {
        return Storage::url($path);
    }

    /**
     * Delete old exports
     */
    public function cleanupOldExports(): int
    {
        $path = config('reports.export_storage_path');
        $files = Storage::files($path);
        $deleted = 0;
        $retentionHours = config('reports.export_retention_hours');
        
        foreach ($files as $file) {
            $lastModified = Storage::lastModified($file);
            $hoursSinceModified = (time() - $lastModified) / 3600;
            
            if ($hoursSinceModified > $retentionHours) {
                Storage::delete($file);
                $deleted++;
            }
        }
        
        return $deleted;
    }

    /**
     * Generate unique filename
     */
    public function generateFilename(string $prefix): string
    {
        return $prefix . '_' . date('Y-m-d_His') . '_' . uniqid();
    }

    /**
     * Export large dataset with chunking
     */
    public function exportLargeDataset($query, string $format, string $filename, array $headers = [], array $metadata = [], int $chunkSize = null): string
    {
        $chunkSize = $chunkSize ?? config('reports.export_chunk_size', 1000);
        $maxRows = config('reports.export_max_rows', 50000);
        
        // Count total rows
        $totalRows = is_object($query) && method_exists($query, 'count') ? $query->count() : 0;
        
        if ($totalRows > $maxRows) {
            throw new \Exception("Dataset too large. Maximum {$maxRows} rows allowed. Please narrow your filters.");
        }
        
        // For small datasets, use regular export
        if ($totalRows <= $chunkSize) {
            $data = is_object($query) && method_exists($query, 'get') ? $query->get() : collect($query);
            return $this->export($data, $format, $filename, $headers, $metadata);
        }
        
        // For large datasets, use chunked export
        return match (strtolower($format)) {
            'csv' => $this->exportLargeToCsv($query, $filename, $headers, $metadata, $chunkSize),
            'excel', 'xlsx' => $this->exportLargeToExcel($query, $filename, $headers, $metadata, $chunkSize),
            'pdf' => throw new \Exception("PDF export not supported for large datasets. Please use CSV or Excel."),
            default => throw new \InvalidArgumentException("Unsupported export format: {$format}"),
        };
    }

    /**
     * Export large dataset to CSV with chunking
     */
    protected function exportLargeToCsv($query, string $filename, array $headers, array $metadata, int $chunkSize): string
    {
        $path = config('reports.export_storage_path') . '/' . $filename . '.csv';
        $tempPath = storage_path('app/' . $path);
        
        // Ensure directory exists
        $directory = dirname($tempPath);
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        $handle = fopen($tempPath, 'w');
        
        // Add BOM for UTF-8
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Add metadata
        if (!empty($metadata)) {
            fputcsv($handle, ['# Export Metadata']);
            foreach ($metadata as $key => $value) {
                fputcsv($handle, ["# {$key}: {$value}"]);
            }
            fputcsv($handle, []);
        }
        
        // Write headers
        if (!empty($headers)) {
            fputcsv($handle, $headers);
        }
        
        $headersWritten = !empty($headers);
        
        // Process in chunks
        $query->chunk($chunkSize, function($chunk) use ($handle, $headers, &$headersWritten) {
            foreach ($chunk as $row) {
                // Transform model to array if needed
                $rowArray = $this->transformRowForExport($row);
                
                // Write headers on first iteration if not already written
                if (!$headersWritten) {
                    $csvHeaders = $headers ?: array_keys($rowArray);
                    fputcsv($handle, $csvHeaders);
                    $headersWritten = true;
                }
                
                // Encode values
                $encodedRow = array_map(function($value) {
                    if (is_null($value)) {
                        return '';
                    }
                    if (is_bool($value)) {
                        return $value ? 'Yes' : 'No';
                    }
                    if (is_array($value) || is_object($value)) {
                        return json_encode($value);
                    }
                    return mb_convert_encoding((string) $value, 'UTF-8', 'UTF-8');
                }, $rowArray);
                
                fputcsv($handle, $encodedRow);
            }
        });
        
        fclose($handle);
        
        return $path;
    }

    /**
     * Transform a row (model or array) for export
     */
    protected function transformRowForExport($row): array
    {
        if (is_array($row)) {
            return $row;
        }
        
        if (is_object($row)) {
            // For Eloquent models, get attributes and relations
            if (method_exists($row, 'toArray')) {
                return $row->toArray();
            }
            
            // For stdClass or other objects
            return (array) $row;
        }
        
        return ['value' => $row];
    }

    /**
     * Export large dataset to Excel with chunking
     */
    protected function exportLargeToExcel($query, string $filename, array $headers, array $metadata, int $chunkSize): string
    {
        $path = config('reports.export_storage_path') . '/' . $filename . '.xlsx';
        
        $export = new class($query, $headers, $metadata, $filename, $chunkSize) implements 
            \Maatwebsite\Excel\Concerns\FromQuery,
            \Maatwebsite\Excel\Concerns\WithHeadings,
            \Maatwebsite\Excel\Concerns\WithStyles,
            \Maatwebsite\Excel\Concerns\ShouldAutoSize,
            \Maatwebsite\Excel\Concerns\WithTitle,
            \Maatwebsite\Excel\Concerns\WithChunkReading
        {
            protected $query;
            protected $headers;
            protected $metadata;
            protected $filename;
            protected $chunkSize;

            public function __construct($query, $headers, $metadata, $filename, $chunkSize)
            {
                $this->query = $query;
                $this->headers = $headers;
                $this->metadata = $metadata;
                $this->filename = $filename;
                $this->chunkSize = $chunkSize;
            }

            public function query()
            {
                return $this->query;
            }

            public function headings(): array
            {
                return $this->headers;
            }

            public function title(): string
            {
                return substr($this->filename, 0, 31);
            }

            public function chunkSize(): int
            {
                return $this->chunkSize;
            }

            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet)
            {
                return [
                    1 => [
                        'font' => [
                            'bold' => true,
                            'color' => ['rgb' => '1F2937'],
                            'size' => 11,
                        ],
                        'fill' => [
                            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'E5E7EB'],
                        ],
                    ],
                ];
            }
        };
        
        Excel::store($export, $path);
        
        return $path;
    }
}
