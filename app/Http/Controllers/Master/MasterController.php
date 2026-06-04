<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    /**
     * Проверка роли мастера
     */
    private function checkMaster()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['master', 'top-master'])) {
            abort(403, 'Доступ только для мастеров');
        }
    }

    /**
     * Дашборд мастера
     */
    public function dashboard()
    {
        $this->checkMaster();
        
        $masterId = auth()->id();
        
        // Записи на сегодня
        $todayAppointments = Appointment::where('master_id', $masterId)
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time', 'asc')
            ->get();
        
        // Предстоящие записи (кроме сегодня)
        $upcomingAppointments = Appointment::where('master_id', $masterId)
            ->whereDate('appointment_date', '>', today())
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->get();
        
        // Статистика
        $totalAppointments = Appointment::where('master_id', $masterId)->count();
        $completedCount = Appointment::where('master_id', $masterId)->where('status', 'completed')->count();
        
        return view('master.dashboard', compact(
            'todayAppointments',
            'upcomingAppointments',
            'totalAppointments',
            'completedCount'
        ));
    }

    /**
     * Изменение статуса записи мастером
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $this->checkMaster();
        
        // Проверяем, что запись принадлежит этому мастеру
        if ($appointment->master_id !== auth()->id()) {
            abort(403, 'Это не ваша запись');
        }
        
        $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled'
        ]);
        
        $appointment->update(['status' => $request->status]);
        
        return back()->with('success', 'Статус записи обновлён');
    }
}