<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // Показать форму записи
    public function create()
    {
        return view('appointment.create');
    }

    // Сохранить запись (упрощённо — только для авторизованных)
    public function store(Request $request)
    {
        // 1. Валидация
        $validated = $request->validate([
            'category' => 'required|in:manicure,pedicure,hair,brows,cosmetology',
            'service' => 'required|string|max:255',
            'basePrice' => 'required|numeric|min:0',
            'masterType' => 'required|in:regular,top',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'promo' => 'nullable|string|max:50',
        ]);

        // 2. Расчёт цены
        $masterFee = ($validated['masterType'] === 'top') ? 300 : 0;
        $discount = (strtoupper($validated['promo'] ?? '') === 'WELCOME10') ? 100 : 0;
        $totalPrice = max(0, $validated['basePrice'] - $discount) + $masterFee;

        // 3. Создаём запись (данные берём из профиля пользователя)
        $appointment = Appointment::create([
            'user_id' => auth()->id(),
            'client_name' => auth()->user()->name,
            'client_phone' => auth()->user()->phone,
            'client_email' => auth()->user()->email,
            'service_category' => $validated['category'],
            'service_name' => $validated['service'],
            'base_price' => $validated['basePrice'],
            'master_type' => $validated['masterType'],
            'master_fee' => $masterFee,
            'appointment_date' => $validated['date'],
            'appointment_time' => $validated['time'],
            'promo_code' => strtoupper($validated['promo'] ?? ''),
            'discount' => $discount,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // 4. Редирект на страницу успеха
        return redirect()
            ->route('appointment.success', $appointment)
            ->with('success', '✅ Запись создана! Ожидайте подтверждения.');
    }

    // Страница успеха
    public function success(Appointment $appointment)
    {
        // Проверка: пользователь видит только свои записи
        if ($appointment->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Доступ запрещён');
        }
        
        return view('appointment.success', compact('appointment'));
    }
}