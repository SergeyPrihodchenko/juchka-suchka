@extends('layouts.app')

@section('title', 'Поиск пары')

@section('content')
<div class="container">
    <div class="search-filter">
        <h4 class="mb-3">
            <i class="fas fa-filter"></i> Фильтры поиска
        </h4>
        <form method="GET" action="{{ route('dogs.index') }}" id="filterForm">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Порода</label>
                    <select name="breed" class="form-select">
                        <option value="">Все породы</option>
                        @foreach($breeds as $breed)
                            <option value="{{ $breed }}" {{ request('breed') == $breed ? 'selected' : '' }}>
                                {{ $breed }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Город</label>
                    <select name="city" class="form-select">
                        <option value="">Все города</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Пол</label>
                    <select name="gender" class="form-select">
                        <option value="">Любой</option>
                        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Мальчик</option>
                        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Девочка</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Сортировка</label>
                    <select name="sort" class="form-select">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Сначала новые</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Сначала старые</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>По имени (А-Я)</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Искать
                    </button>
                </div>
            </div>
        </form>
    </div>
    
    <div class="row">
        @forelse($dogs as $dog)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 card-hover">
                    <div class="position-relative">
                        <img src="{{ $dog->avatar_url }}" class="card-img-top dog-card-img" alt="{{ $dog->name }}">
                        @if($dog->isInHeat())
                            <span class="position-absolute top-0 end-0 badge bg-danger m-2">
                                <i class="fas fa-fire"></i> В течке
                            </span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $dog->name }}</h5>
                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fas fa-tag"></i> {{ $dog->breed }}<br>
                                <i class="fas fa-map-marker-alt"></i> {{ $dog->city }}<br>
                                <i class="fas fa-calendar"></i> {{ $dog->age }}
                            </small>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('dogs.show', $dog) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Анкета
                            </a>
                            @auth
                                @php
                                    $isLiked = in_array($dog->id, $likedDogIds);
                                @endphp
                                <button class="btn btn-sm like-btn {{ $isLiked ? 'liked' : '' }}" 
                                        onclick="{{ $isLiked ? "unlikeDog({$dog->id}, this)" : "likeDog({$dog->id}, this)" }}">
                                    <i class="{{ $isLiked ? 'fas' : 'far' }} fa-heart fa-lg"></i>
                                </button>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-dog fa-4x text-muted mb-3"></i>
                <h3>Собаки не найдены</h3>
                <p>Попробуйте изменить параметры поиска</p>
            </div>
        @endforelse
    </div>
    
    <div class="d-flex justify-content-center mt-4">
        {{ $dogs->links() }}
    </div>
</div>
@endsection