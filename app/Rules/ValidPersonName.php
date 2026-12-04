<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidPersonName implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Nama tidak valid.');

            return;
        }

        $trimmed = trim($value);

        if (mb_strlen($trimmed) < 2) {
            $fail('Nama minimal harus terdiri dari 2 karakter.');

            return;
        }

        if (mb_strlen($trimmed) > 100) {
            $fail('Nama maksimal 100 karakter.');

            return;
        }

        if (preg_match('/\d/', $trimmed)) {
            $fail('Nama tidak boleh mengandung angka.');

            return;
        }

        if (! preg_match('/^[\p{L}\s\.\'\-,]+$/u', $trimmed)) {
            $fail('Nama hanya boleh berisi huruf, spasi, titik, koma, apostrof, atau tanda hubung.');
        }
    }
}
