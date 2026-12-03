<?php

namespace App\Support;

class PhoneNumber
{
    /**
     * Normalize an Indonesian phone/WhatsApp number by stripping formatting characters
     * and converting leading +62 or 62 prefixes to 0.
     */
    public static function normalize(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $cleaned = preg_replace('/[\s\-\.\(\)]+/', '', trim($value)) ?? '';

        if (str_starts_with($cleaned, '+62')) {
            $cleaned = '0'.substr($cleaned, 3);
        } elseif (str_starts_with($cleaned, '62') && strlen($cleaned) >= 11) {
            $cleaned = '0'.substr($cleaned, 2);
        }

        return $cleaned;
    }

    /**
     * Check whether the phone number contains only valid digits (10-15 digits)
     * and follows Indonesian mobile/landline prefix conventions.
     */
    public static function isValid(?string $value): bool
    {
        $raw = trim((string) $value);

        if ($raw === '' || ! preg_match('/^[\d\s\-\.\(\)\+]+$/', $raw)) {
            return false;
        }

        $normalized = self::normalize($raw);

        return (bool) preg_match('/^08\d{8,13}$/', $normalized)
            || (bool) preg_match('/^0[2-9]\d{8,13}$/', $normalized);
    }
}
