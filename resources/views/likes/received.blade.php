@extends('layouts.app')

@section('title', 'Кто лайкнул')

@section('content')
<div class="container">
    <h2 class="text-white mb-4">
        <i class="fas fa-heart"></i> Кто лайкнул меня
    </h2>
    
    @forelse($receivedLikes as $like)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="{{ $like->fromDog->avatar_url }}" class="dog-avatar-sm" alt="{{ $like->fromDog->name }}">
                    </div>
                    <div class="col">
                        <h5 class="mb-1">{{ $like->fromDog->name }}</h5>
                        <p class="mb-0 text-muted">
                            {{ $like->fromDog->breed }}, {{ $like->fromDog->city }}
                        </p>
                        <small>лайкнул {{ $like->created_at->diffForHumans() }}</small>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('dogs.show', $like->fromDog) }}" class="btn btn-primary">
                            <i class="fas fa-eye"></i> Посмотреть
                        </a>
                        <button class="btn btn-success" onclick="likeDog({{ $like->fromDog->id }}, this)">
                            <i class="fas fa-heart"></i> Лайкнуть в ответ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5 bg-white rounded">
            <i class="fas fa-heart-broken fa-4x text-muted mb-3"></i>
            <h3>Пока никого нет</h3>
            <p>Заполните анкету подробнее, чтобы получать больше лайков!</p>
            <a href="{{ route('dog.edit') }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Улучшить анкету
            </a>
        </div>
    @endforelse
</div>
@endsection