<?php

use Carbon\Carbon;

if (!function_exists('app_version')) {
    /**
     * Get the dynamic application version.
     *
     * @return string
     */
    function app_version(): string
    {
        return config('app.version', '1.11.15');
    }
}

if (!function_exists('format_bytes')) {
    /**
     * Format file size in bytes to human-readable string.
     *
     * @param int|float|null $bytes
     * @param int $precision
     * @return string
     */
    function format_bytes($bytes, int $precision = 2): string
    {
        if (empty($bytes) || !is_numeric($bytes) || $bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $power = floor(log($bytes, 1024));
        $power = min($power, count($units) - 1);

        return round($bytes / pow(1024, $power), $precision) . ' ' . $units[$power];
    }
}

if (!function_exists('format_date')) {
    /**
     * Safely format a date or return fallback string.
     *
     * @param mixed $date
     * @param string $format
     * @param string $fallback
     * @return string
     */
    function format_date($date, string $format = 'd M, Y', string $fallback = '—'): string
    {
        if (empty($date)) {
            return $fallback;
        }

        try {
            return Carbon::parse($date)->format($format);
        } catch (\Throwable $e) {
            return $fallback;
        }
    }
}

if (!function_exists('is_blank_value')) {
    /**
     * Check if a value is null, whitespace, or empty string.
     *
     * @param mixed $value
     * @return bool
     */
    function is_blank_value($value): bool
    {
        return is_null($value) || (is_string($value) && trim($value) === '');
    }
}
