@extends('layouts.app')

@section('title', 'Админ-панель — Мадам Жу-Жу')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Панель управления</h1>
        <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">➕ Создать запись</a>
    </div>

    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Всего записей</h5>
                    <p class="card-text display-6">{{ $totalAppointments ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Ожидают</h5>
                    <p class="card-text display-6">{{ $pendingCount ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Подтверждено</h5>
                    <p class="card-text display-6">{{ $confirmedCount ?? 0 }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Выручка</h5>
                    <p class="card-text display-6">{{ number_format($totalRevenue ?? 0, 0, '.', ' ') }} ₽</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Таблица записей -->
    <div class="card">
        <div class="card-header">
            <h5>📋 Последние записи</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Клиент</th>
                            <th>Услуга</th>
                            <th>Тип мастера</th>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments ?? [] as $appointment)
                        <tr>
                            <td>{{ $appointment->id }}</td>
                            <td>
                                {{ $appointment->client_name }}<br>
                                <small class="text-muted">{{ $appointment->client_phone }}</small>
                            </td>
                            <td>{{ $appointment->service_name }}</td>
                            <td>
                                @if($appointment->master_type == 'top')
                                    <span class="badge bg-warning">👑 Топ</span>
                                @else
                                    <span class="badge bg-secondary">Обычный</span>
                                @endif
                            </td>
                            <td>{{ $appointment->appointment_date }}</td>
                            <td>{{ $appointment->appointment_time }}</td>
                            <td>{{ number_format($appointment->total_price, 0, '.', ' ') }} ₽</td>
                            <td>
                                @switch($appointment->status)
                                    @case('pending')
                                        <span class="badge bg-warning">⏳ Ожидает</span>
                                        @break
                                    @case('confirmed')
                                        <span class="badge bg-success">✅ Подтверждена</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-info">✔️ Выполнена</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">❌ Отменена</span>
                                        @break
                                @endswitch
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    @if($appointment->status == 'pending')
                                        <form action="{{ route('admin.appointments.status', $appointment) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="btn btn-success">✅</button>
                                        </form>
                                        <form action="{{ route('admin.appointments.status', $appointment) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="btn btn-danger">❌</button>
                                        </form>
                                    @endif
                                    @if($appointment->status == 'confirmed')
                                        <form action="{{ route('admin.appointments.status', $appointment) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-primary">✔️</button>
                                        </form>
                                        <form action="{{ route('admin.appointments.status', $appointment) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="btn btn-danger">❌</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">Нет записей</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection