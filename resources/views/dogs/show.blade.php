@extends('layouts.app')

@section('title', $dog->name)

@section('content')
<div class="container">
    <div class="row">
        <!-- Фото -->
        <div class="col-md-5 mb-4">
            <div class="card">
                <img src="{{ $dog->avatar_url }}" class="card-img-top" alt="{{ $dog->name }}" style="height: 400px; object-fit: cover;">
                @if($dog->gallery_urls)
                    <div class="card-body">
                        <div class="row g-2">
                            @foreach($dog->gallery_urls as $photo)
                                <div class="col-4">
                                    <img src="{{ $photo }}" class="img-fluid rounded" style="height: 100px; object-fit: cover; cursor: pointer;" onclick="window.open('{{ $photo }}')">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Информация -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h1 class="card-title">
                            {{ $dog->name }}
                            @if($dog->gender === 'male')
                                <i class="fas fa-mars text-primary"></i>
                            @else
                                <i class="fas fa-venus text-danger"></i>
                            @endif
                        </h1>
                        @auth && $myDog && $myDog->id != $dog->id
                            <button class="btn btn-lg like-btn {{ $isLiked ? 'liked' : '' }}" 
                                    onclick="{{ $isLiked ? "unlikeDog({$dog->id}, this)" : "likeDog({$dog->id}, this)" }}">
                                <i class="{{ $isLiked ? 'fas' : 'far' }} fa-heart fa-2x"></i>
                            </button>
                        @endauth
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5><i class="fas fa-tag"></i> Порода</h5>
                            <p>{{ $dog->breed }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-calendar"></i> Возраст</h5>
                            <p>{{ $dog->age }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-weight-hanging"></i> Вес</h5>
                            <p>{{ $dog->weight }} кг</p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-map-marker-alt"></i> Город</h5>
                            <p>{{ $dog->city }}</p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-info-circle"></i> О себе</h5>
                        <p>{{ $dog->description }}</p>
                    </div>
                    
                    @if($dog->has_vaccinations || $dog->has_chip)
                        <div class="mb-4">
                            <h5><i class="fas fa-notes-medical"></i> Здоровье</h5>
                            <ul class="list-unstyled">
                                @if($dog->has_vaccinations)
                                    <li><i class="fas fa-check-circle text-success"></i> Привит</li>
                                @endif
                                @if($dog->has_chip)
                                    <li><i class="fas fa-microchip"></i> Чипирован</li>
                                @endif
                                @if($dog->pedigree)
                                    <li><i class="fas fa-award"></i> Родословная</li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    
                    <!-- Контакты -->
                    <div class="mb-4">
                        <h5><i class="fas fa-address-card"></i> Контакты</h5>
                        @if($canSeeContacts)
                            <div class="alert alert-success">
                                <i class="fas fa-lock-open"></i> Контакты открыты
                                <hr>
                                @if($dog->owner_phone)
                                    <p><i class="fas fa-phone"></i> {{ $dog->owner_phone }}</p>
                                @endif
                                @if($dog->owner_email)
                                    <p><i class="fas fa-envelope"></i> {{ $dog->owner_email }}</p>
                                @endif
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-lock"></i> 
                                Контакты скрыты. Поставьте лайк, чтобы открыть их при взаимной симпатии.
                            </div>
                        @endif
                    </div>
                    
                    @if($myDog && $myDog->id == $dog->id)
                        <div class="d-grid gap-2">
                            <a href="{{ route('dog.edit') }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Редактировать анкету
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection