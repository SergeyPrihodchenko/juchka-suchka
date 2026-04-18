@extends('layouts.app')

@section('title', 'О нас')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-info-circle"></i> О сервисе «Жучка и Сучка»</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-paw fa-4x text-primary"></i>
                        <h2 class="mt-3">Жучка и Сучка</h2>
                        <p class="lead">Сервис для поиска пары для собак</p>
                    </div>
                    
                    <h5>Наша миссия</h5>
                    <p>Помочь владельцам собак найти идеальную пару для своих питомцев для здорового потомства.</p>
                    
                    <h5 class="mt-4">Почему мы?</h5>
                    <ul>
                        <li>✓ Удобный поиск по фильтрам</li>
                        <li>✓ Безопасность и конфиденциальность</li>
                        <li>✓ Тысячи активных пользователей</li>
                        <li>✓ Бесплатная регистрация</li>
                        <li>✓ Модерация анкет</li>
                    </ul>
                    
                    <h5 class="mt-4">Контакты</h5>
                    <p>
                        <i class="fas fa-envelope"></i> support@zhuchka-suchka.ru<br>
                        <i class="fas fa-phone"></i> +7 (999) 123-45-67<br>
                        <i class="fab fa-telegram"></i> t.me/zhuchka_suchka
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection