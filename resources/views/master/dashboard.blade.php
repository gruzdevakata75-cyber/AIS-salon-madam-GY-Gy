@extends('layouts.app')

@section('title', 'Кабинет мастера — Мадам Жу-Жу')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>👩‍🔧 Кабинет мастера</h1>
        <span class="badge bg-info fs-6">{{ auth()->user()->role === 'top-master' ? '👑 Топ-мастер' : '️ Мастер' }}</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">📅 Мои записи на сегодня</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Время</th>
                            <th>Клиент</th>
                            <th>Услуга</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $item)
                        <tr>
                            <td>{{ $item->appointment_time }}</td>
                            <td>
                                <strong>{{ $item->client_name }}</strong><br>
                                <small class="text-muted">{{ $item->client_phone }}</small>
                            </td>
                            <td>{{ $item->service_name }}</td>
                            <td>
                                @if($item->status == 'pending')
                                    <span class="badge bg-warning">⏳ Ожидает</span>
                                @elseif($item->status == 'confirmed')
                                    <span class="badge bg-success">✅ Подтверждена</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    @if($item->status == 'pending')
                                        <form action="{{ route('master.appointments.status', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="btn btn-outline-success">✓ Подтвердить</button>
                                        </form>
                                    @endif
                                    @if($item->status == 'confirmed')
                                        <form action="{{ route('master.appointments.status', $item) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-outline-primary">✔️ Завершить</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Нет активных записей</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection