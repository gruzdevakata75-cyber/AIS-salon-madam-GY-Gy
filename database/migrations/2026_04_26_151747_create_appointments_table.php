<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            
            // Клиент (связь с users)
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Данные клиента (если не авторизован)
            $table->string('client_name')->nullable();
            $table->string('client_phone')->nullable();
            $table->string('client_email')->nullable();
            
            // Услуга
            $table->string('service_category'); // manicure, pedicure, hair...
            $table->string('service_name');     // конкретная услуга
            $table->decimal('base_price', 10, 2);
            
            // Мастер
            $table->enum('master_type', ['regular', 'top'])->default('regular');
            $table->decimal('master_fee', 10, 2)->default(0);
            
            // Дата и время
            $table->date('appointment_date');
            $table->time('appointment_time');
            
            // Промокод и скидка
            $table->string('promo_code')->nullable();
            $table->decimal('discount', 10, 2)->default(0);
            
            // Итоговая цена
            $table->decimal('total_price', 10, 2);
            
            // Статус
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])
                  ->default('pending');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};