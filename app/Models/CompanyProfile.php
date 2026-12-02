<?php

namespace App\Models;

use App\Helpers\PhoneHelper;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use LogsActivity;

    protected $fillable = ['contact_title', 'contact_description', 'address', 'email', 'phone'];

    /**
     * Nomor telepon untuk tautan tel: (angka saja, awalan 0 menjadi +62).
     */
    protected function phoneHref(): Attribute
    {
        return Attribute::get(fn () => PhoneHelper::international($this->phone));
    }
}
