<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBrandLogoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        // Hanya favicon yang boleh berformat ICO
        $types = $this->route('slot') === 'favicon' ? 'png,jpg,jpeg,webp,ico' : 'png,jpg,jpeg,webp';

        // Nama field = nama slot, supaya pesan error tampil di kartu yang benar
        return [
            $this->route('slot') => ['required', 'file', 'mimes:'.$types, 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [$this->route('slot') => 'gambar'];
    }
}
