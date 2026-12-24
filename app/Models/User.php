<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'country',
        'avatar',
        'role',
        'status',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Les informations de livraison minimales sont-elles renseignées ?
     */
    public function hasCompleteProfile(): bool
    {
        return filled($this->phone)
            && filled($this->address)
            && filled($this->city);
    }

    public function missingProfileFields(): array
    {
        return collect([
            'phone' => 'téléphone',
            'address' => 'adresse',
            'city' => 'ville',
        ])->filter(fn ($label, $field) => blank($this->{$field}))->values()->all();
    }
}
