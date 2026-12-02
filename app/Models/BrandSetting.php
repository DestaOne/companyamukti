<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class BrandSetting extends Model
{
    use LogsActivity;

    protected $fillable = ['navbar_logo', 'footer_logo', 'favicon'];
}
