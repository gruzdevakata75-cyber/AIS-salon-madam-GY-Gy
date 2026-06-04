<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'password', 'role', 'bonus_balance'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Cast attributes to native types.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'bonus_balance' => 'decimal:2',
        ];
    }

    // 🔹 ХЕЛПЕРЫ ДЛЯ ПРОВЕРКИ РОЛЕЙ
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMaster(): bool
    {
        return in_array($this->role, ['master', 'top-master']);
    }

    public function isTopMaster(): bool
    {
        return $this->role === 'top-master';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    // 🔹 СВЯЗЬ: У пользователя много записей (Appointment)
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'user_id');
    }
}