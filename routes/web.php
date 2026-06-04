<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;

// ==================== 🌍 ПУБЛИЧНЫЕ МАРШРУТЫ ====================

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Страницы услуг и акций (статичные)
Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/promotions', function () {
    return view('promotions');
})->name('promotions');

// ==================== 🔐 АВТОРИЗАЦИЯ ====================

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ==================== 👤 ЛИЧНЫЙ КАБИНЕТ КЛИЕНТА ====================

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('client.dashboard');
    })->name('dashboard');
});

// ==================== ✂️ ЗАПИСЬ НА УСЛУГУ ====================

Route::middleware('auth')->group(function () {
    Route::get('/appointment/create', [AppointmentController::class, 'create'])->name('appointment.create');
    Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.store');
    Route::get('/appointment/success/{appointment}', [AppointmentController::class, 'success'])->name('appointment.success');
});

// ==================== 👨‍💼 АДМИН-ПАНЕЛЬ ====================

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    
    // Дашборд админа (статистика + последние записи)
    Route::get('/dashboard', [AdminAppointmentController::class, 'dashboard'])->name('dashboard');
    
    // Управление записями
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments');
    Route::get('/appointments/create', [AdminAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AdminAppointmentController::class, 'store'])->name('appointments.store');
    
    // 🔧 Смена статуса записи
    Route::patch('/appointments/{appointment}/status', [AdminAppointmentController::class, 'updateStatus'])->name('appointments.status');
    
    // Просмотр деталей записи
    Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
});

// ==================== 👩‍🔧 КАБИНЕТ МАСТЕРА / ТОП-МАСТЕРА ====================

Route::middleware('auth')->prefix('master')->name('master.')->group(function () {
    
    // 📅 Расписание на день
    Route::get('/dashboard', function () {
        if (!auth()->check() || !auth()->user()->isMaster()) {
            abort(403, 'Доступ запрещён');
        }
        
        $masterType = auth()->user()->role === 'top-master' ? 'top' : 'regular';
        
        $appointments = \App\Models\Appointment::where('master_type', $masterType)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();
            
        return view('master.dashboard', compact('appointments'));
    })->name('dashboard');
    
    // ✅ Смена статуса записи
    Route::patch('/appointments/{appointment}/status', function (\App\Models\Appointment $appointment) {
        if (!auth()->check() || !auth()->user()->isMaster()) {
            abort(403, 'Доступ запрещён');
        }
        
        request()->validate([
            'status' => 'required|in:confirmed,completed'
        ]);
        
        $appointment->update(['status' => request('status')]);
        
        return back()->with('success', '✅ Статус записи обновлён');
    })->name('appointments.status');
});

