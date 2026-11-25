<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHomeServiceCardsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'cards' => ['required', 'array'],
            'cards.*' => ['required', 'integer', 'exists:service_items,id', 'distinct'],
        ];
    }

    public function messages(): array
    {
        return [
            'cards.*.distinct' => 'Satu layanan tidak boleh dipilih di lebih dari satu card.',
            'cards.*.exists' => 'Layanan yang dipilih tidak ditemukan.',
            'cards.*.required' => 'Pilih layanan untuk setiap card.',
        ];
    }
}
