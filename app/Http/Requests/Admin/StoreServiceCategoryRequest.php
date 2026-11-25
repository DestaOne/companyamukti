<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'icon' => ['required', Rule::in(array_keys(config('admin.category_icons')))],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'tab' => 'nama singkat', 'icon' => 'ikon'];
    }
}
