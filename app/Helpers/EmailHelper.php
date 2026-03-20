<?php

namespace App\Helpers;

class EmailHelper
{
    /**
     * Format currency with rupee symbol and 2 decimal places
     *
     * @param float|int $amount
     * @return string
     */
    public static function formatCurrency($amount): string
    {
        return '₹' . number_format((float)$amount, 2);
    }

    /**
     * Format date for email display
     *
     * @param string|\DateTime $date
     * @return string
     */
    public static function formatDate($date): string
    {
        if (is_string($date)) {
            $date = new \DateTime($date);
        }
        return $date->format('d M, Y');
    }

    /**
     * Format datetime for email display
     *
     * @param string|\DateTime $datetime
     * @return string
     */
    public static function formatDateTime($datetime): string
    {
        if (is_string($datetime)) {
            $datetime = new \DateTime($datetime);
        }
        return $datetime->format('d M, Y h:i A');
    }

    /**
     * Get application logo URL
     *
     * @return string
     */
    public static function getLogoUrl(): string
    {
        return asset('images/logo.png');
    }

    /**
     * Get brand primary color
     *
     * @return string
     */
    public static function getPrimaryColor(): string
    {
        return '#10B981'; // Green color for FarmTradeX
    }

    /**
     * Get brand secondary color
     *
     * @return string
     */
    public static function getSecondaryColor(): string
    {
        return '#059669';
    }
}
