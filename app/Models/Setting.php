<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'logo',
        'favicon',
        'email',
        'phone',
        'whatsapp',
        'facebook',
        'instagram',
        'linkedin',
        'address',
        'shipping_fee',
        'currency',
        'maintenance',
    ];

    protected $casts = [
        'shipping_fee' => 'decimal:2',
        'maintenance' => 'boolean',
    ];
}
