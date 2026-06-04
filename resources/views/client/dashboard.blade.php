@extends('layouts.app')

@section('title', 'Мой кабинет — Мадам Жу-Жу')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2>👤 Личный кабинет</h2>
        <p class="text-muted">Добро пожаловать, {{ Auth::user()->name }}!</p>
    </div>
    <div class="col-auto">
        <a href="{{ route('appointment.create') }}" class="btn btn-primary">
            ✂️ Записаться
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Бонусный баланс -->
    <div class="col-md-4">
        <div class="card h-100 border-success">
            <div class="card-body text-center">
                <h5 class="card-title text-success">🎁 Бонусный баланс</h5>
                <p class="display-4 fw-bold text-success mb-0">
                    {{ number_format(Auth::user()->bonus_balance, 0, '.', ' ') }} ₽
                </p>
            </div>
        </div>
    </div>
    
    <!-- Всего записей -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5 class="card-title">📋 Всего записей</h5>
                <p class="display-4 fw-bold mb-0">
                    {{ Auth::user()->appointments()->count() }}
                </p>
            </div>
        </div>
    </div>
    
    <!-- Активных записей -->
    <div class="col-md-4">
        <div class="card h-100 border-primary">
            <div class="card-body text-center">
                <h5 class="card-title text-primary">⏳ Активных</h5>
                <p class="display-4 fw-bold text-primary mb-0">
                    {{ Auth::user()->appointments()->whereIn('status', ['pending', 'confirmed'])->count() }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Активные записи -->
<div class="mt-5">
    <h4 class="mb-3">📅 Мои активные записи</h4>
    
    @php
        $activeAppointments = Auth::user()->appointments()
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();
    @endphp
    
    @if($activeAppointments->count() > 0)
        <div class="list-group">
            @foreach($activeAppointments as $appointment)
                <div class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">
                            {{ $appointment->service_name }}
                            @if($appointment->master_type === 'top')
                                <span class="badge bg-warning text-dark">👑 Топ-мастер</span>
                            @endif
                        </h6>
                        <small class="text-primary fw-bold">
                            {{ $appointment->appointment_date->format('d.m.Y') }} в {{ $appointment->appointment_time }}
                        </small>
                    </div>
                    <p class="mb-1">
                        Статус: <span class="badge bg-{{ $appointment->status === 'pending' ? 'warning' : 'success' }}">
                            {{ $appointment->status_ru }}
                        </span>
                    </p>
                    <small class="text-muted">
                        💰 {{ number_format($appointment->total_price, 0, '.', ' ') }} ₽
                    </small>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            У вас пока нет активных записей. 
            <a href="{{ route('appointment.create') }}">Запишитесь прямо сейчас!</a>
        </div>
    @endif
</div>

<!-- История записей -->
<div class="mt-5">
    <h4 class="mb-3">📜 История посещений</h4>
    
    @php
        $historyAppointments = Auth::user()->appointments()
            ->whereIn('status', ['completed', 'cancelled'])
            ->orderBy('appointment_date', 'desc')
            ->limit(5)
            ->get();
    @endphp
    
    @if($historyAppointments->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Дата</th>
                        <th>Услуга</th>
                        <th>Статус</th>
                        <th>Цена</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($historyAppointments as $appointment)
                        <tr>
                            <td>{{ $appointment->appointment_date->format('d.m.Y') }}</td>
                            <td>{{ $appointment->service_name }}</td>
                            <td>
                                <span class="badge bg-{{ $appointment->status === 'completed' ? 'success' : 'secondary' }}">
                                    {{ $appointment->status_ru }}
                                </span>
                            </td>
                            <td>{{ number_format($appointment->total_price, 0, '.', ' ') }} ₽</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-muted">История пуста</p>
    @endif
</div>
@endsection