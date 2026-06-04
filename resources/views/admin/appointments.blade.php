@extends('layouts.app')

@section('title', 'Управление записями')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📋 Управление записями</h1>
        <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">➕ Создать запись</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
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
                @forelse($appointments as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>
                        {{ $item->client_name }}<br>
                        <small class="text-muted">{{ $item->client_phone }}</small>
                    </td>
                    <td>{{ $item->service_name }}</td>
                    <td>
                        @if($item->master_type == 'top')
                            <span class="badge bg-warning">👑 Топ</span>
                        @else
                            <span class="badge bg-secondary">Обычный</span>
                        @endif
                    </td>
                    <td>{{ $item->appointment_date }}</td>
                    <td>{{ $item->appointment_time }}</td>
                    <td>{{ number_format($item->total_price, 0, '.', ' ') }} ₽</td>
                    <td>
                        @switch($item->status)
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
                            @if($item->status == 'pending')
                                <form action="{{ route('admin.appointments.status', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="btn btn-success">✅</button>
                                </form>
                            @endif
                            @if($item->status != 'cancelled' && $item->status != 'completed')
                                <form action="{{ route('admin.appointments.status', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="btn btn-danger">❌</button>
                                </form>
                            @endif
                            @if($item->status == 'confirmed')
                                <form action="{{ route('admin.appointments.status', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="btn btn-primary">✔️</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Нет записей</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection