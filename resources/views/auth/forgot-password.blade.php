@extends('layouts.app')

@section('title', 'Восстановление пароля')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h4 class="mb-0"><i class="fas fa-key"></i> Восстановление пароля</h4>
                </div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    <p class="text-muted mb-3">Введите ваш email, и мы отправим ссылку для сброса пароля.</p>
                    
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="fas fa-paper-plane"></i> Отправить ссылку
                        </button>
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}">Вспомнили пароль? Войдите</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection