<?php

namespace App\Http\Requests\Admin;

use App\Helpers\FlashHelper;
use Illuminate\Contracts\Validation\Validator;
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

    // File di atas batas ukuran ditolak PHP sebelum divalidasi, jadi kenali dari kode error upload atau aturan max
    protected function failedValidation(Validator $validator): void
    {
        $slot = $this->route('slot');
        $phpLimit = in_array($this->file($slot)?->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);

        if ($phpLimit || isset($validator->failed()[$slot]['Max'])) {
            session()->flash('flash', FlashHelper::error('Gambar terlalu besar. Ukuran maksimal 2 MB.', 'Gambar Terlalu Besar')['flash']);
        }

        parent::failedValidation($validator);
    }
}
