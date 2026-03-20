<?php

namespace App\Services;

class ChartService
{
    /**
     * Prepare line chart data
     */
    public function prepareLineChartData(array $data, string $labelKey, string $valueKey): array
    {
        return [
            'labels' => array_column($data, $labelKey),
            'datasets' => [
                [
                    'label' => ucfirst($valueKey),
                    'data' => array_column($data, $valueKey),
                    'borderColor' => config('reports.chart_colors.primary'),
                    'backgroundColor' => $this->hexToRgba(config('reports.chart_colors.primary'), 0.1),
                    'tension' => 0.4,
                    'fill' => true,
                ],
            ],
        ];
    }

    /**
     * Prepare bar chart data
     */
    public function prepareBarChartData(array $data, string $labelKey, string $valueKey, array $options = []): array
    {
        $colors = $options['colors'] ?? $this->generateColorPalette(count($data));

        return [
            'labels' => array_column($data, $labelKey),
            'datasets' => [
                [
                    'label' => $options['label'] ?? ucfirst($valueKey),
                    'data' => array_column($data, $valueKey),
                    'backgroundColor' => $colors,
                    'borderColor' => array_map(fn($color) => $this->darkenColor($color, 20), $colors),
                    'borderWidth' => 1,
                ],
            ],
        ];
    }

    /**
     * Prepare pie chart data
     */
    public function preparePieChartData(array $data, string $labelKey, string $valueKey): array
    {
        $colors = $this->generateColorPalette(count($data));

        return [
            'labels' => array_column($data, $labelKey),
            'datasets' => [
                [
                    'data' => array_column($data, $valueKey),
                    'backgroundColor' => $colors,
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
        ];
    }

    /**
     * Prepare multi-dataset line chart
     */
    public function prepareMultiLineChartData(array $data, string $labelKey, array $valueKeys, array $labels = []): array
    {
        $colors = config('reports.chart_colors');
        $colorKeys = array_keys($colors);

        $chartDatasets = [];
        foreach ($valueKeys as $index => $valueKey) {
            $colorKey = $colorKeys[$index % count($colorKeys)];
            $label = $labels[$valueKey] ?? ucfirst($valueKey);
            
            $chartDatasets[] = [
                'label' => $label,
                'data' => array_column($data, $valueKey),
                'borderColor' => $colors[$colorKey],
                'backgroundColor' => $this->hexToRgba($colors[$colorKey], 0.1),
                'tension' => 0.4,
                'fill' => false,
            ];
        }

        return [
            'labels' => array_column($data, $labelKey),
            'datasets' => $chartDatasets,
        ];
    }

    /**
     * Calculate trend percentage
     */
    public function calculateTrend(array $data, string $valueKey): float
    {
        if (count($data) < 2) {
            return 0;
        }

        $values = array_column($data, $valueKey);
        $firstValue = reset($values);
        $lastValue = end($values);

        if ($firstValue == 0) {
            return $lastValue > 0 ? 100 : 0;
        }

        return round((($lastValue - $firstValue) / $firstValue) * 100, 2);
    }

    /**
     * Generate color palette
     */
    protected function generateColorPalette(int $count): array
    {
        $baseColors = array_values(config('reports.chart_colors'));
        $colors = [];

        for ($i = 0; $i < $count; $i++) {
            $colors[] = $baseColors[$i % count($baseColors)];
        }

        return $colors;
    }

    /**
     * Convert hex color to rgba
     */
    protected function hexToRgba(string $hex, float $alpha = 1): string
    {
        $hex = ltrim($hex, '#');
        
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    }

    /**
     * Darken a hex color
     */
    protected function darkenColor(string $hex, int $percent): string
    {
        $hex = ltrim($hex, '#');
        
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        $r = max(0, min(255, $r - ($r * $percent / 100)));
        $g = max(0, min(255, $g - ($g * $percent / 100)));
        $b = max(0, min(255, $b - ($b * $percent / 100)));
        
        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }

    /**
     * Format number for display
     */
    public function formatNumber(float $number, int $decimals = 0): string
    {
        if ($number >= 1000000) {
            return round($number / 1000000, 1) . 'M';
        } elseif ($number >= 1000) {
            return round($number / 1000, 1) . 'K';
        }
        
        return number_format($number, $decimals);
    }
}
