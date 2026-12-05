<?php

namespace App\Services;

class CommonService
{
    /**
     * Generate UUID v4 (8-4-4-4-12 format)
     */
    public function generateUUID(): string
    {
        $date = strtolower(date('Ymd')); // YYYYMMDD

        $random = bin2hex(random_bytes(13));

        return sprintf(
            '%s-%s-%s-%s-%s',
            $date,
            substr($random, 2, 4),
            substr($random, 6, 4),
            substr($random, 10, 4),
            substr($random, 14, 12)
        );
    }
}