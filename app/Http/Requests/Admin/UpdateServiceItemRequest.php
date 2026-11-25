<?php

namespace App\Http\Requests\Admin;

class UpdateServiceItemRequest extends StoreServiceItemRequest
{
    public function rules(): array
    {
        // Gambar boleh dikosongkan saat edit (tetap memakai gambar lama)
        return [...parent::rules(), 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']];
    }
}
