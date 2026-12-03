<?php

namespace App\Rules;

use App\Support\PhoneNumber;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IndonesianPhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) && ! is_numeric($value)) {
            $fail('Nomor WhatsApp / telepon tidak valid.');

            return;
        }

        $raw = trim((string) $value);

        if (! preg_match('/^[\d\s\-\.\(\)\+]+$/', $raw)) {
            $fail('Nomor WhatsApp / telepon hanya boleh berisi angka dan tanda + atau spasi.');

            return;
        }

        $normalized = PhoneNumber::normalize($raw);
        $digitsOnly = preg_replace('/\D+/', '', $normalized) ?? '';
        $length = strlen($digitsOnly);

        if ($length < 10) {
            $fail('Nomor WhatsApp / telepon minimal harus terdiri dari 10 digit angka.');

            return;
        }

        if ($length > 15) {
            $fail('Nomor WhatsApp / telepon maksimal 15 digit angka.');

            return;
        }

        if (! PhoneNumber::isValid($raw)) {
            $fail('Format nomor WhatsApp / telepon Indonesia tidak valid (contoh: 081234567890 atau +6281234567890).');
        }
    }
}
