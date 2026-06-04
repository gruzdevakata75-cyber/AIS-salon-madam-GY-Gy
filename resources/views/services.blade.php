@extends('layouts.app')

@section('title', 'Услуги — Мадам Жу-Жу')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-2">💅 Наши услуги</h1>
    <p class="text-center text-muted mb-5">Профессиональный уход за собой в Кузьминках</p>

    <!-- Ногтевой сервис -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-dark text-white py-3">
            <h3 class="mb-0">💅 Ногтевой сервис</h3>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Маникюр классический</h6>
                            <small class="text-muted">Обрезной/аппаратный</small>
                        </div>
                        <strong class="fs-5">700 ₽</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Покрытие гель-лак</h6>
                            <small class="text-muted">Стойкость до 3 недель</small>
                        </div>
                        <strong class="fs-5">1 000 ₽</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Наращивание ногтей</h6>
                            <small class="text-muted">Гель/акрил</small>
                        </div>
                        <strong class="fs-5">2 500 ₽</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Снятие покрытия</h6>
                            <small class="text-muted">Без повреждения</small>
                        </div>
                        <strong class="fs-5">300 ₽</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Парикмахерская -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-primary text-white py-3">
            <h3 class="mb-0">✂️ Парикмахерская</h3>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Женская стрижка</h6>
                            <small class="text-muted">Мытьё + укладка</small>
                        </div>
                        <strong class="fs-5">3 000 ₽</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Мужская стрижка</h6>
                            <small class="text-muted">Классическая/модельная</small>
                        </div>
                        <strong class="fs-5">1 800 ₽</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Окрашивание</h6>
                            <small class="text-muted">В один тон</small>
                        </div>
                        <strong class="fs-5">5 000 ₽</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Укладка</h6>
                            <small class="text-muted">Праздничная/вечерняя</small>
                        </div>
                        <strong class="fs-5">1 500 ₽</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Косметология -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-info text-white py-3">
            <h3 class="mb-0">✨ Косметология</h3>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Чистка лица</h6>
                            <small class="text-muted">Механическая/ультразвуковая</small>
                        </div>
                        <strong class="fs-5">2 500 ₽</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Пилинг</h6>
                            <small class="text-muted">Поверхностный</small>
                        </div>
                        <strong class="fs-5">2 000 ₽</strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <h6 class="mb-1">Массаж лица</h6>
                            <small class="text-muted">Классический/лимфодренажный</small>
                        </div>
                        <strong class="fs-5">1 800 ₽</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Акции -->
    <div class="alert alert-success text-center mt-4">
        <h5>🎁 Первое посещение — скидка 10%!</h5>
        <p class="mb-0">Используйте промокод <strong>WELCOME10</strong> при записи</p>
    </div>
</div>
@endsection