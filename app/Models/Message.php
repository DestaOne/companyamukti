<?php

namespace App\Models;

use App\Helpers\PhoneHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

// Tidak memakai LogsActivity: pesan datang dari pengunjung dan sudah punya notifikasi sendiri
class Message extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'subject', 'body', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    /**
     * Waktu pesan diterima dalam zona waktu admin (config admin.timezone).
     */
    protected function receivedAt(): Attribute
    {
        return Attribute::get(fn () => $this->created_at->copy()->timezone(config('admin.timezone'))->translatedFormat('d M Y, H:i'));
    }

    /**
     * Tautan balas lewat WhatsApp, teks sapaan sudah terisi.
     */
    protected function whatsappUrl(): Attribute
    {
        return Attribute::get(fn () => 'https://wa.me/'.ltrim(PhoneHelper::international($this->phone), '+')
            .'?text='.rawurlencode("Halo {$this->name}, kami dari Amukti Bumi menanggapi pesan Anda tentang \"{$this->subject}\"."));
    }

    /**
     * Tautan balas lewat aplikasi email, subjek sudah terisi.
     */
    protected function replyMailUrl(): Attribute
    {
        return Attribute::get(fn () => 'mailto:'.$this->email.'?subject='.rawurlencode('Re: '.$this->subject));
    }
}
