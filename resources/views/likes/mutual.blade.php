@extends('layouts.app')

@section('title', 'Взаимные симпатии')

@section('content')
<div class="container">
    <h2 class="text-white mb-4">
        <i class="fas fa-handshake"></i> Взаимные симпатии
    </h2>
    
    @php
        $mutualDogs = collect();
        foreach($mutualLikes as $like) {
            $mutualDogs->push($like->fromDog);
        }
        foreach($myMutualLikes as $like) {
            $mutualDogs->push($like->toDog);
        }
        $mutualDogs = $mutualDogs->unique('id');
    @endphp
    
    @forelse($mutualDogs as $dog)
        <div class="card mb-3 bg-success text-white">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="{{ $dog->avatar_url }}" class="dog-avatar-sm" alt="{{ $dog->name }}">
                    </div>
                    <div class="col">
                        <h5 class="mb-1">{{ $dog->name }}</h5>
                        <p class="mb-0">
                            {{ $dog->breed }}, {{ $dog->city }}
                        </p>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('dogs.show', $dog) }}" class="btn btn-light">
                            <i class="fas fa-comments"></i> Связаться
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5 bg-white rounded">
            <i class="fas fa-handshake fa-4x text-muted mb-3"></i>
            <h3>Пока нет взаимных симпатий</h3>
            <p>Ставьте больше лайков, и они обязательно появятся!</p>
            <a href="{{ route('dogs.index') }}" class="btn btn-primary">
                <i class="fas fa-search"></i> Найти пару
            </a>
        </div>
    @endforelse
</div>
@endsection