<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactSetting extends Model
{
    protected $fillable = [
        'heading_id',
        'heading_ja',
        'intro_id',
        'intro_ja',
        'phone_label',
        'phone_href',
        'hours_id',
        'hours_ja',
        'whatsapp_label_id',
        'whatsapp_label_ja',
        'whatsapp_url',
        'email',
        'email_label_id',
        'email_label_ja',
        'organization',
        'address_id',
        'address_ja',
        'copyright',
    ];

    public function links(): HasMany
    {
        return $this->hasMany(FooterLink::class)->orderBy('sort')->orderBy('id');
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }

    public function showsWhatsapp(): bool
    {
        return filled($this->whatsapp_label_id) && filled($this->whatsapp_url);
    }

    public function showsEmail(): bool
    {
        return filled($this->email_label_id) && filled($this->email);
    }

    public function mailto(): string
    {
        $email = (string) $this->email;

        return str_starts_with($email, 'mailto:') ? $email : 'mailto:'.$email;
    }
}
