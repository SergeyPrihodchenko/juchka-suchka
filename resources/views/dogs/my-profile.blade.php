@extends('layouts.app')

@section('title', 'Моя анкета')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <img src="{{ $dog->avatar_url }}" class="card-img-top" alt="{{ $dog->name }}" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h3>{{ $dog->name }}</h3>
                    <p class="text-muted">{{ $dog->breed }}, {{ $dog->age }}</p>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <h5>{{ $likesReceived }}</h5>
                                <small class="text-muted">Получено лайков</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2">
                                <h5>{{ $mutualLikes }}</h5>
                                <small class="text-muted">Взаимных</small>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('dog.edit') }}" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-edit"></i> Редактировать
                    </a>
                    
                    <form action="{{ route('dog.toggle-active') }}" method="POST" class="d-inline w-100">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn {{ $dog->is_active ? 'btn-warning' : 'btn-success' }} w-100">
                            <i class="fas {{ $dog->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                            {{ $dog->is_active ? 'Деактивировать' : 'Активировать' }} анкету
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Информация</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Кличка:</strong> {{ $dog->name }}</p>
                            <p><strong>Пол:</strong> {{ $dog->gender === 'male' ? 'Мальчик' : 'Девочка' }}</p>
                            <p><strong>Порода:</strong> {{ $dog->breed }}</p>
                            <p><strong>Возраст:</strong> {{ $dog->age }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Город:</strong> {{ $dog->city }}</p>
                            <p><strong>Вес:</strong> {{ $dog->weight }} кг</p>
                            <p><strong>Статус:</strong> 
                                @if($dog->is_active)
                                    <span class="badge bg-success">Активна</span>
                                @else
                                    <span class="badge bg-secondary">Неактивна</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <hr>
                    <p><strong>О себе:</strong></p>
                    <p>{{ $dog->description }}</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-images"></i> Фотографии</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        @foreach($dog->getMedia('gallery') as $photo)
                            <div class="col-4">
                                <div class="position-relative">
                                    <img src="{{ $photo->getUrl() }}" class="img-fluid rounded" style="height: 150px; object-fit: cover; width: 100%;">
                                    <form action="{{ route('dog.delete-photo', $photo->id) }}" method="POST" class="position-absolute top-0 end-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger m-1" onclick="return confirm('Удалить фото?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection