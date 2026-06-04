<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Если таблица ещё не создана — создаём с нуля:
            if (!Schema::hasTable('users')) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->enum('role', ['client', 'master', 'top-master', 'admin'])
                      ->default('client');
                $table->decimal('bonus_balance', 10, 2)->default(0);
                $table->rememberToken();
                $table->timestamps();
            } else {
                // Если таблица уже есть — просто добавляем role
                $table->enum('role', ['client', 'master', 'top-master', 'admin'])
                      ->default('client')->after('password');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};