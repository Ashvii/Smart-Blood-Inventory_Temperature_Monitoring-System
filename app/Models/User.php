<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_confirmed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'two_factor_enabled' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function bloodBanks(): BelongsToMany
    {
        return $this->belongsToMany(BloodBank::class)->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isStaff(): bool
    {
        return $this->role === UserRole::Staff;
    }

    public function isMonitoring(): bool
    {
        return $this->role === UserRole::Monitoring;
    }

    public function canManageInventory(): bool
    {
        return $this->role->canManageInventory();
    }

    public function belongsToBloodBank(int $bloodBankId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->bloodBanks()->where('blood_banks.id', $bloodBankId)->exists();
    }

    public function accessibleBloodBankIds(): array
    {
        if ($this->isAdmin()) {
            return BloodBank::query()->pluck('id')->all();
        }

        return $this->bloodBanks()->pluck('blood_banks.id')->all();
    }
}
