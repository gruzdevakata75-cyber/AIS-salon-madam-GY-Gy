@extends('layouts.app')

@section('title', 'Главная — Мадам Жу-Жу')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold">Добро пожаловать в «Мадам Жу-Жу»!</h1>
    <p class="fs-5 text-muted">Маникюр, педикюр, стрижки и косметология в Кузьминках.</p>
    <a href="{{ route('appointment.create') }}" class="btn btn-primary btn-lg mt-3">Записаться на процедуру</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="h-100 p-4 text-white bg-dark rounded-3">
            <h3>💅 Ногтевой сервис</h3>
            <p>Маникюр, педикюр, наращивание.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="h-100 p-4 bg-white border rounded-3">
            <h3>✂️ Парикмахерская</h3>
            <p>Стрижки, укладки, окрашивания.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="h-100 p-4 text-white bg-primary rounded-3">
            <h3>✨ Косметология</h3>
            <p>Чистки, пилинги, брови.</p>
        </div>
    </div>
</div>

<div class="p-4 mb-4 bg-light border rounded-3">
    <h4>🔥 Акции</h4>
    <div class="alert alert-success mb-0">Скидка 10% на первое посещение!</div>
</div>
@endsection