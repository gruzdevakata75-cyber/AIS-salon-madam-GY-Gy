@extends('layouts.app')

@section('title', 'Запись подтверждена')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <div class="mb-4">
                    <span style="font-size: 4rem;">✅</span>
                </div>
                <h2 class="mb-3">Запись создана!</h2>
                <p class="text-muted mb-4">
                    Мы отправили подтверждение на вашу почту.<br>
                    Наш менеджер свяжется с вами в ближайшее время.
                </p>
                
                <div class="alert alert-info text-start">
                    <strong>Детали записи:</strong><br>
                    📅 {{ $appointment->appointment_date->format('d.m.Y') }}<br>
                    ⏰ {{ $appointment->appointment_time }}<br>
                    💇 {{ $appointment->service_name }}<br>
                    💰 {{ number_format($appointment->total_price, 0, '.', ' ') }} ₽
                </div>
                
                <a href="{{ route('home') }}" class="btn btn-primary">
                    ← На главную
                </a>
            </div>
        </div>
    </div>
</div>
@endsection