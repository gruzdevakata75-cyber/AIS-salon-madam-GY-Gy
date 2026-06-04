@extends('layouts.app')

@section('title', 'Акции — Мадам Жу-Жу')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-2">🔥 Акции и спецпредложения</h1>
    <p class="text-center text-muted mb-5">Выгодные предложения для наших клиентов</p>

    <!-- Акция 1: Первое посещение -->
    <div class="card mb-4 border-danger shadow-sm">
        <div class="card-header bg-danger text-white py-3">
            <h3 class="mb-0">🎁 Первое посещение</h3>
        </div>
        <div class="card-body text-center py-4">
            <h2 class="text-danger display-6 mb-3">Скидка 10%</h2>
            <p class="fs-5">На любую услугу при первом визите в наш салон</p>
            <div class="alert alert-light d-inline-block border">
                <strong>Промокод:</strong> 
                <code class="text-danger fs-5 fw-bold">WELCOME10</code>
            </div>
            <p class="text-muted mt-3"><small>✅ Действует бессрочно</small></p>
            <a href="{{ route('appointment.create') }}" class="btn btn-danger mt-3">
                ✂️ Записаться со скидкой
            </a>
        </div>
    </div>

    <!-- Акция 2: Приведи подругу -->
    <div class="card mb-4 border-success shadow-sm">
        <div class="card-header bg-success text-white py-3">
            <h3 class="mb-0">👯 Приведи подругу</h3>
        </div>
        <div class="card-body text-center py-4">
            <h2 class="text-success display-6 mb-3">Бонус 500₽</h2>
            <p class="fs-5">Вам и вашей подруге начисляется по 500 бонусных рублей</p>
            <div class="alert alert-light d-inline-block border">
                <small>✅ После завершения визита подруги</small>
            </div>
            <p class="text-muted mt-3"><small>💰 Накопленные бонусы можно потратить на любые услуги</small></p>
        </div>
    </div>

    <!-- Акция 3: День рождения -->
    <div class="card mb-4 border-warning shadow-sm">
        <div class="card-header bg-warning text-dark py-3">
            <h3 class="mb-0">🎂 День рождения</h3>
        </div>
        <div class="card-body text-center py-4">
            <h2 class="text-warning display-6 mb-3">Скидка 15%</h2>
            <p class="fs-5">В день рождения и 3 дня после</p>
            <div class="alert alert-light d-inline-block border">
                <small>📋 При предъявлении паспорта</small>
            </div>
            <p class="text-muted mt-3"><small>⚠️ Не суммируется с другими акциями</small></p>
        </div>
    </div>

    <!-- Акция 4: Постоянным клиентам -->
    <div class="card mb-4 border-info shadow-sm">
        <div class="card-header bg-info text-white py-3">
            <h3 class="mb-0">⭐ Постоянным клиентам</h3>
        </div>
        <div class="card-body text-center py-4">
            <h2 class="text-info display-6 mb-3">Накопительная система</h2>
            <p class="fs-5">5% от каждой оплаты возвращается на бонусный счёт</p>
            <div class="alert alert-light d-inline-block border">
                <small>💳 Можно оплатить до 30% услуг бонусами</small>
            </div>
            <p class="text-muted mt-3"><small>🔄 Автоматически при каждой записи</small></p>
        </div>
    </div>

    <!-- Кнопка записи -->
    <div class="text-center mt-5">
        <a href="{{ route('appointment.create') }}" class="btn btn-primary btn-lg px-5">
            ✂️ Записаться сейчас
        </a>
    </div>
</div>
@endsection