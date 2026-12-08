<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FooterLink extends Model
{
    protected $fillable = [
        'contact_setting_id',
        'label_id',
        'label_ja',
        'url',
        'sort',
    ];

    public function contactSetting(): BelongsTo
    {
        return $this->belongsTo(ContactSetting::class);
    }
}
