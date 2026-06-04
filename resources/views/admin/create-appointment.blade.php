@extends('layouts.app')

@section('title', 'Создать запись')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>➕ Создать новую запись</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.appointments.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Имя клиента *</label>
                                <input type="text" name="client_name" class="form-control @error('client_name') is-invalid @enderror" value="{{ old('client_name') }}" required>
                                @error('client_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Телефон *</label>
                                <input type="text" name="client_phone" class="form-control @error('client_phone') is-invalid @enderror" value="{{ old('client_phone') }}" required>
                                @error('client_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email" name="client_email" class="form-control @error('client_email') is-invalid @enderror" value="{{ old('client_email') }}">
                                @error('client_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Название услуги *</label>
                                <input type="text" name="service_name" class="form-control @error('service_name') is-invalid @enderror" value="{{ old('service_name') }}" required>
                                @error('service_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Базовая цена *</label>
                                <input type="number" step="0.01" name="base_price" class="form-control @error('base_price') is-invalid @enderror" value="{{ old('base_price') }}" required>
                                @error('base_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Тип мастера</label>
                                <select name="master_type" class="form-control">
                                    <option value="regular">Обычный мастер</option>
                                    <option value="top">Топ-мастер (+300₽)</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Дата *</label>
                                <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" value="{{ old('appointment_date') }}" required>
                                @error('appointment_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Время *</label>
                                <input type="time" name="appointment_time" class="form-control @error('appointment_time') is-invalid @enderror" value="{{ old('appointment_time') }}" required>
                                @error('appointment_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Статус</label>
                                <select name="status" class="form-control">
                                    <option value="pending">Ожидает</option>
                                    <option value="confirmed">Подтверждена</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.appointments') }}" class="btn btn-secondary">Назад</a>
                            <button type="submit" class="btn btn-primary">💾 Сохранить запись</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection