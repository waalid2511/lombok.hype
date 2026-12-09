<?php

namespace App\Support;

class PhoneHelper
{
    /**
     * Normalize Indonesian WhatsApp numbers into 08xxxxxxxx format for consistent comparison.
     */
    public static function normalize(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', trim($phone)) ?? '';

        if (str_starts_with($digits, '62')) {
            return '0'.substr($digits, 2);
        }

        if (str_starts_with($digits, '8')) {
            return '0'.$digits;
        }

        return $digits;
    }

    /**
     * Convert a phone number into international 628xxx format for wa.me links.
     */
    public static function toInternational(string $phone): string
    {
        $normalized = self::normalize($phone);

        if (str_starts_with($normalized, '0')) {
            return '62'.substr($normalized, 1);
        }

        return $normalized;
    }

    /**
     * Build a wa.me URL with an optional prefilled message.
     */
    public static function waMeUrl(string $phone, string $message = ''): string
    {
        $intl = self::toInternational($phone);
        $base = 'https://wa.me/'.$intl;

        if ($message === '') {
            return $base;
        }

        return $base.'?text='.rawurlencode($message);
    }
}
