@extends('layouts.app')

@section('title', 'Создать анкету')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-dog"></i> Создание анкеты собаки</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dog.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Кличка *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Пол *</label>
                                <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                    <option value="">Выберите</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Мальчик</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Девочка</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Порода *</label>
                                <input type="text" name="breed" class="form-control @error('breed') is-invalid @enderror" value="{{ old('breed') }}" required>
                                @error('breed')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Дата рождения *</label>
                                <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date') }}" required>
                                @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Город *</label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}" required>
                                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Вес (кг) *</label>
                                <input type="number" step="0.1" name="weight" class="form-control @error('weight') is-invalid @enderror" value="{{ old('weight') }}" required>
                                @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Описание *</label>
                                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                                <small class="text-muted">Расскажите о характере, здоровье, прививках, требованиях к партнеру</small>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Телефон владельца</label>
                                <input type="text" name="owner_phone" class="form-control" value="{{ old('owner_phone') }}">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email владельца</label>
                                <input type="email" name="owner_email" class="form-control" value="{{ old('owner_email') }}">
                            </div>
                            
                            <div class="col-12 mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="show_contacts_immediately" class="form-check-input" value="1" {{ old('show_contacts_immediately') ? 'checked' : '' }}>
                                    <label class="form-check-label">
                                        Показывать контакты сразу (без взаимного лайка)
                                    </label>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Аватарка *</label>
                                <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/*" required>
                                @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Дополнительные фото</label>
                                <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
                                <small class="text-muted">Можно выбрать несколько фото</small>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
                                    <label class="form-check-label">
                                        Анкета активна (будут видеть другие пользователи)
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-save"></i> Создать анкету
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection