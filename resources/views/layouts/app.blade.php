<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Мадам Жу-Жу')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- 🍔 МЕНЮ -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                💅 Мадам Жу-Жу
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('services') }}">Услуги</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('promotions') }}">Акции</a>
                    </li>
                </ul>
                
                <div class="d-flex gap-2 align-items-center">
                    @auth
                        <span class="text-white me-2">👋 {{ Auth::user()->name }}</span>
                        
                        @php
                            $dashboardRoute = match(auth()->user()->role) {
                                'admin' => route('admin.dashboard'),
                                'master', 'top-master' => route('master.dashboard'),
                                default => route('dashboard'),
                            };
                            
                            $dashboardLabel = match(auth()->user()->role) {
                                'admin' => '👨‍ Админка',
                                'master', 'top-master' => '👩‍ Кабинет',
                                default => '👤 Кабинет',
                            };
                        @endphp
                        
                        <a href="{{ $dashboardRoute }}" class="btn btn-outline-light btn-sm">
                            {{ $dashboardLabel }}
                        </a>
                        
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link text-white p-0">✕</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Войти</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Регистрация</a>
                    @endauth
                    <a href="{{ route('appointment.create') }}" class="btn btn-primary btn-sm">✂️ Записаться</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 📦 КОНТЕНТ СТРАНИЦЫ -->
    <main>
        @yield('content')
    </main>

    <!-- 🔻 ПОДВАЛ -->
    <footer class="bg-light border-top py-4 mt-5">
        <div class="container text-center text-muted">
            <small>📍 г. Москва, м. Кузьминки | 📞 +7 (999) 000-00-00</small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Скрипты конкретных страниц -->
    @yield('scripts')
    
</body>
</html>