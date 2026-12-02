<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dibatasi middleware auth di routes/admin.php
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'tab' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'tab' => 'nama singkat'];
    }
}
