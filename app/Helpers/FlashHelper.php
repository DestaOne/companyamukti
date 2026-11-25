<?php

namespace App\Helpers;

/**
 * Pesan popup admin. Dipakai di controller: ->with(FlashHelper::success('Pesan', 'Judul')).
 * Judul bersifat opsional; bawaannya "Berhasil" / "Gagal".
 */
class FlashHelper
{
    /** @return array{flash: array{type: string, title: string, message: string}} */
    public static function success(string $message, string $title = 'Berhasil'): array
    {
        return self::make('success', $message, $title);
    }

    /** @return array{flash: array{type: string, title: string, message: string}} */
    public static function error(string $message, string $title = 'Gagal'): array
    {
        return self::make('error', $message, $title);
    }

    private static function make(string $type, string $message, string $title): array
    {
        return ['flash' => compact('type', 'title', 'message')];
    }
}
