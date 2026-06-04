<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Проверка роли администратора
     */
    private function checkAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Доступ только для администратора');
        }
    }

    /**
     * Дашборд администратора (статистика + последние записи)
     */
    public function dashboard()
    {
        $this->checkAdmin();
        
        $totalAppointments = Appointment::count();
        $pendingCount = Appointment::where('status', 'pending')->count();
        $confirmedCount = Appointment::where('status', 'confirmed')->count();
        $completedCount = Appointment::where('status', 'completed')->count();
        
        // ✅ ИСПРАВЛЕНО: выручка считается по ПОДТВЕРЖДЁННЫМ и ВЫПОЛНЕННЫМ записям.
        // При смене статуса на "cancelled" запись исключается из суммы -> выручка уменьшается.
        $totalRevenue = Appointment::whereIn('status', ['confirmed', 'completed'])->sum('total_price');
        
        // Последние 10 записей для таблицы
        $appointments = Appointment::orderBy('appointment_date', 'desc')
                                   ->orderBy('appointment_time', 'desc')
                                   ->limit(10)
                                   ->get();
        
        return view('admin.dashboard', compact(
            'totalAppointments', 
            'pendingCount', 
            'confirmedCount',
            'completedCount',
            'totalRevenue',
            'appointments'
        ));
    }

    /**
     * Список всех записей (полная таблица)
     */
    public function index()
    {
        $this->checkAdmin();
        
        $appointments = Appointment::orderBy('appointment_date', 'desc')
                                   ->orderBy('appointment_time', 'desc')
                                   ->get();
        
        return view('admin.appointments', compact('appointments'));
    }

    /**
     * Изменение статуса записи
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $this->checkAdmin();
        
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);

        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Статус записи обновлён');
    }

    /**
     * Форма создания записи (администратором)
     */
    public function create()
    {
        $this->checkAdmin();
        
        return view('admin.create-appointment');
    }

    /**
     * Сохранение новой записи (администратором)
     */
    public function store(Request $request)
    {
        $this->checkAdmin();
        
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_phone' => 'required|string|max:20',
            'client_email' => 'nullable|email|max:255',
            'service_name' => 'required|string|max:255',
            'base_price' => 'required|numeric|min:0',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'status' => 'required|in:pending,confirmed',
        ]);

        $validated['service_category'] = $request->service_category ?? 'other';
        $validated['master_type'] = $request->master_type ?? 'regular';
        $validated['master_fee'] = ($validated['master_type'] === 'top') ? 300 : 0;
        $validated['total_price'] = $validated['base_price'] + $validated['master_fee'];
        $validated['discount'] = 0;
        $validated['promo_code'] = null;
        $validated['user_id'] = null;

        Appointment::create($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', '✅ Запись создана');
    }
}