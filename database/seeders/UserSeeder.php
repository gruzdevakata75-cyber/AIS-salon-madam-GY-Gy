<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 👨‍ АДМИНИСТРАТОР
        User::updateOrCreate(
            ['email' => 'admin@madame-zhuzhu.ru'],
            [
                'name' => 'Директор Ирина',
                'phone' => '+7 (999) 000-00-01',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'bonus_balance' => 0,
            ]
        );

        // 👩‍🔧 ОБЫЧНЫЙ МАСТЕР
        User::updateOrCreate(
            ['email' => 'master@madame-zhuzhu.ru'],
            [
                'name' => 'Мастер Анна',
                'phone' => '+7 (999) 000-00-02',
                'password' => Hash::make('master123'),
                'role' => 'master',
                'bonus_balance' => 0,
            ]
        );

        // 👑 ТОП-МАСТЕР
        User::updateOrCreate(
            ['email' => 'top@madame-zhuzhu.ru'],
            [
                'name' => 'Топ-мастер Елена',
                'phone' => '+7 (999) 000-00-03',
                'password' => Hash::make('top123'),
                'role' => 'top-master',
                'bonus_balance' => 0,
            ]
        );

        // 👤 КЛИЕНТ
        User::updateOrCreate(
            ['email' => 'client@madame-zhuzhu.ru'],
            [
                'name' => 'Клиент Мария',
                'phone' => '+7 (999) 000-00-04',
                'password' => Hash::make('client123'),
                'role' => 'client',
                'bonus_balance' => 500,
            ]
        );
    }
}