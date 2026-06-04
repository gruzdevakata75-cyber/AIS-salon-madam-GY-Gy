<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'user_id',
        'client_name',
        'client_phone',
        'client_email',
        'service_category',
        'service_name',
        'base_price',
        'master_type',
        'master_fee',
        'appointment_date',
        'appointment_time',
        'promo_code',
        'discount',
        'total_price',
        'status',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'base_price' => 'decimal:2',
        'master_fee' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // Связь с клиентом (User)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Полное имя клиента
    public function getClientDisplayNameAttribute(): string
    {
        if ($this->user) {
            return $this->user->name;
        }
        return $this->client_name ?? 'Гость';
    }

    // Статус на русском
    public function getStatusRuAttribute(): string
    {
        $statuses = [
            'pending' => 'Ожидает подтверждения',
            'confirmed' => 'Подтверждена',
            'completed' => 'Завершена',
            'cancelled' => 'Отменена',
        ];
        return $statuses[$this->status] ?? $this->status;
    }
}