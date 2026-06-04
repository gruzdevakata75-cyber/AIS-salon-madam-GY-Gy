@extends('layouts.app')

@section('title', 'Запись на услугу — Мадам Жу-Жу')

@section('styles')
<style>
    .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
    }
    .price-badge {
        font-weight: 600;
        color: #0d6efd;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <!-- Заголовок -->
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary me-3">← Назад</a>
            <h2 class="mb-0">✂️ Запись на услугу</h2>
        </div>

        <!-- Форма записи -->
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('appointment.store') }}" method="POST" id="bookingForm">
                    @csrf

                    <!-- 1. Выбор категории услуги -->
                    <div class="mb-4">
                        <label for="category" class="form-label fw-bold">Категория услуги <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg @error('category') is-invalid @enderror" 
                                id="category" name="category" required onchange="updateServices()">
                            <option value="">Выберите категорию...</option>
                            <option value="manicure">💅 Маникюр</option>
                            <option value="pedicure">🦶 Педикюр</option>
                            <option value="hair">✂️ Парикмахерские услуги</option>
                            <option value="brows">👁️ Брови и ресницы</option>
                            <option value="cosmetology">✨ Косметология</option>
                        </select>
                        <div class="invalid-feedback">Выберите категорию услуги</div>
                    </div>

                    <!-- 2. Выбор конкретной услуги -->
                    <div class="mb-4" id="serviceBlock" style="display: none;">
                        <label for="service" class="form-label fw-bold">Конкретная услуга <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg @error('service') is-invalid @enderror" 
                                id="service" name="service" required onchange="updatePrice()">
                            <option value="">Сначала выберите категорию</option>
                        </select>
                        <div class="invalid-feedback">Выберите услугу из списка</div>
                        <input type="hidden" id="basePrice" name="basePrice" value="0">
                    </div>

                    <!-- 3. Выбор мастера -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Мастер <span class="text-danger">*</span></label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="masterType" id="masterRegular" value="regular" checked onchange="updatePrice()">
                            <label class="btn btn-outline-primary" for="masterRegular">👩‍🔧 Обычный мастер</label>

                            <input type="radio" class="btn-check" name="masterType" id="masterTop" value="top" onchange="updatePrice()">
                            <label class="btn btn-outline-warning" for="masterTop">👑 Топ-мастер (+300₽)</label>
                        </div>
                    </div>

                    <!-- 4. Дата и время -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="date" class="form-label fw-bold">Дата <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control form-control-lg @error('date') is-invalid @enderror" 
                                   id="date" name="date" 
                                   min="{{ date('Y-m-d') }}" 
                                   onchange="loadTimeSlots()"
                                   required>
                            <div class="invalid-feedback">Введите корректную дату (не в прошлом)</div>
                        </div>
                        <div class="col-md-6">
                            <label for="time" class="form-label fw-bold">Время <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg @error('time') is-invalid @enderror" 
                                    id="time" name="time" required disabled>
                                <option value="">Сначала выберите дату</option>
                            </select>
                            <div class="invalid-feedback">Выберите свободное время</div>
                        </div>
                    </div>

                    <!-- 5. Промокод -->
                    <div class="mb-4">
                        <label for="promo" class="form-label fw-bold">Промокод (необязательно)</label>
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control @error('promo') is-invalid @enderror" 
                                   id="promo" name="promo" 
                                   placeholder="Например: WELCOME10"
                                   pattern="[A-Za-z0-9]+">
                            <button class="btn btn-outline-secondary" type="button" onclick="applyPromo()">Применить</button>
                        </div>
                        <div class="invalid-feedback">Промокод должен содержать только буквы и цифры</div>
                        <div id="promoMessage" class="form-text"></div>
                    </div>

                    <!-- 6. Итоговая стоимость -->
                    <div class="alert alert-info d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Итого к оплате:</span>
                        <span class="fs-4 fw-bold text-primary" id="totalPrice">0 ₽</span>
                    </div>

                    <!-- 7. Кнопка отправки -->
                    <button type="submit" class="btn btn-primary btn-lg w-100" id="submitBtn">
                        ✅ Подтвердить запись
                    </button>
                </form>
            </div>
        </div>

        <!-- Подсказка -->
        <div class="text-center mt-3 text-muted small">
            💡 Ваша запись будет подтверждена администратором в ближайшее время
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    // Базовые цены на услуги
    const services = {
        manicure: [
            { name: 'Покрытие гель-лак', price: 1000 },
            { name: 'Маникюр классический', price: 700 },
            { name: 'Наращивание ногтей', price: 2500 }
        ],
        pedicure: [
            { name: 'Педикюр классический', price: 1200 },
            { name: 'SMART-педикюр', price: 1700 }
        ],
        hair: [
            { name: 'Женская стрижка', price: 3000 },
            { name: 'Мужская стрижка', price: 1800 },
            { name: 'Окрашивание', price: 5000 }
        ],
        brows: [
            { name: 'Оформление бровей', price: 800 },
            { name: 'Наращивание ресниц 2D', price: 2300 }
        ],
        cosmetology: [
            { name: 'Чистка лица', price: 2500 },
            { name: 'Ламинирование ресниц', price: 1500 }
        ]
    };

    let discount = 0;

    // Обновление списка услуг при выборе категории
    function updateServices() {
        const category = document.getElementById('category').value;
        const serviceSelect = document.getElementById('service');
        const serviceBlock = document.getElementById('serviceBlock');
        
        serviceSelect.innerHTML = '<option value="">Выберите услугу...</option>';
        
        if (category && services[category]) {
            services[category].forEach(item => {
                const option = document.createElement('option');
                option.value = item.name;
                option.dataset.price = item.price;
                option.textContent = `${item.name} — ${item.price} ₽`;
                serviceSelect.appendChild(option);
            });
            serviceBlock.style.display = 'block';
        } else {
            serviceBlock.style.display = 'none';
        }
        updatePrice();
    }

    // Расчёт итоговой цены
    function updatePrice() {
        const serviceSelect = document.getElementById('service');
        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const basePrice = selectedOption.dataset.price || 0;
        
        const masterType = document.querySelector('input[name="masterType"]:checked').value;
        const topMasterFee = (masterType === 'top') ? 300 : 0;
        
        const total = Math.max(0, basePrice - discount) + topMasterFee;
        
        document.getElementById('basePrice').value = basePrice;
        document.getElementById('totalPrice').textContent = total + ' ₽';
    }

    // Применение промокода
    function applyPromo() {
        const promo = document.getElementById('promo').value.toUpperCase();
        const message = document.getElementById('promoMessage');
        
        if (promo === 'WELCOME10') {
            discount = 100;
            message.textContent = '✅ Промокод применён! Скидка 100 ₽';
            message.className = 'form-text text-success';
            updatePrice();
        } else if (promo === '') {
            discount = 0;
            message.textContent = '';
            updatePrice();
        } else {
            discount = 0;
            message.textContent = '❌ Промокод не найден';
            message.className = 'form-text text-danger';
            updatePrice();
        }
    }

    // Загрузка временных слотов (заглушка)
    function loadTimeSlots() {
        const date = document.getElementById('date').value;
        const timeSelect = document.getElementById('time');
        
        if (!date) return;
        
        const slots = ['10:00', '11:30', '13:00', '14:30', '16:00', '17:30'];
        
        timeSelect.innerHTML = '<option value="">Выберите время...</option>';
        slots.forEach(slot => {
            const option = document.createElement('option');
            option.value = slot;
            option.textContent = slot;
            timeSelect.appendChild(option);
        });
        
        timeSelect.disabled = false;
        updatePrice();
    }

    // Валидация при отправке формы
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        let hasError = false;
        
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        
        const service = document.getElementById('service');
        const date = document.getElementById('date');
        const time = document.getElementById('time');
        
        if (!service.value) {
            service.classList.add('is-invalid');
            hasError = true;
        }
        if (!date.value) {
            date.classList.add('is-invalid');
            hasError = true;
        }
        if (!time.value || time.disabled) {
            time.classList.add('is-invalid');
            hasError = true;
        }
        
        if (hasError) {
            e.preventDefault();
            document.querySelector('.is-invalid')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return false;
        }
        return true;
    });

    // Убираем ошибку при изменении поля
    document.querySelectorAll('select, input').forEach(field => {
        field.addEventListener('change', function() {
            this.classList.remove('is-invalid');
        });
    });
</script>
@endsection