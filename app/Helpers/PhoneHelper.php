<?php

namespace App\Helpers;

class PhoneHelper
{
    /**
     * Nomor telepon format internasional (angka saja dengan awalan +; awalan 0 menjadi +62).
     */
    public static function international(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        return str_starts_with($digits, '0') ? '+62'.substr($digits, 1) : '+'.$digits;
    }
}
