<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Жучка и Сучка - Поиск пары для собак</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Slick Carousel -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            overflow-x: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        /* Hero Section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, rgba(102,126,234,0.95) 0%, rgba(118,75,162,0.95) 100%);
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .floating-dogs {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 40%;
            opacity: 0.1;
            pointer-events: none;
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .stat-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .stat-icon i {
            font-size: 40px;
            color: white;
        }
        
        /* Dog Card */
        .dog-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        
        .dog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .dog-card-img {
            height: 250px;
            object-fit: cover;
            width: 100%;
        }
        
        .dog-card-body {
            padding: 20px;
        }
        
        /* Breed Badge */
        .breed-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .breed-badge:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }
        
        /* Testimonial Card */
        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .testimonial-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #667eea;
        }
        
        .rating i {
            color: #ffc107;
            margin: 0 2px;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 30px;
            padding: 60px;
            text-align: center;
            color: white;
        }
        
        /* Buttons */
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            color: white;
        }
        
        .btn-outline-gradient {
            background: transparent;
            color: white;
            border: 2px solid white;
            padding: 10px 25px;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .btn-outline-gradient:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
        }
        
        /* Slick Carousel Custom */
        .slick-prev, .slick-next {
            z-index: 1;
        }
        
        .slick-prev:before, .slick-next:before {
            color: #667eea;
            font-size: 30px;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Footer */
        .footer {
            background: rgba(0,0,0,0.9);
            color: white;
            padding: 50px 0 20px;
        }
        
        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer a:hover {
            color: white;
            text-decoration: underline;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
            transition: all 0.3s;
        }
        
        .social-icon:hover {
            background: #667eea;
            transform: translateY(-3px);
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 36px;
            }
            
            .cta-section {
                padding: 30px;
            }
            
            .stat-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}" style="font-size: 1.8rem; font-weight: 700;">
                <i class="fas fa-paw"></i> Жучка и Сучка
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dogs.index') }}">Найти пару</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">О нас</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('rules') }}">Правила</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Вход</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-gradient ms-2" href="{{ route('register') }}">
                                <i class="fas fa-dog"></i> Регистрация
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->dog)
                                    <li><a class="dropdown-item" href="{{ route('dog.my') }}">
                                        <i class="fas fa-dog"></i> Моя анкета
                                    </a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('dog.create') }}">
                                        <i class="fas fa-plus"></i> Создать анкету
                                    </a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> Выйти
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6 text-white" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-4">
                        Найдите идеальную пару<br>
                        для вашего питомца 🐾
                    </h1>
                    <p class="lead mb-4">
                        Тысячи собак уже нашли любовь на нашем сервисе. 
                        Присоединяйтесь к дружной семье Жучка и Сучка!
                    </p>
                    <div class="d-flex gap-3">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-dog"></i> Создать анкету
                            </a>
                            <a href="{{ route('dogs.index') }}" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-search"></i> Найти пару
                            </a>
                        @else
                            <a href="{{ route('dogs.index') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-search"></i> Найти пару
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left">
                    <img src="https://cdn.pixabay.com/photo/2020/07/06/01/33/dog-5374910_640.png" 
                         alt="Собака" class="img-fluid" style="max-width: 80%;">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Statistics Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-dog"></i>
                        </div>
                        <h3 class="fw-bold">{{ number_format($totalDogs) }}</h3>
                        <p class="text-muted mb-0">Активных собак</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        <h3 class="fw-bold">{{ number_format($totalBreeds) }}</h3>
                        <p class="text-muted mb-0">Пород представлено</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="fw-bold">{{ number_format($totalLikes) }}</h3>
                        <p class="text-muted mb-0">Лайков поставлено</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="fw-bold">{{ number_format($totalUsers) }}</h3>
                        <p class="text-muted mb-0">Довольных владельцев</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Recent Dogs Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold text-white">Новые участники</h2>
                <p class="lead text-white">Познакомьтесь с новыми друзьями</p>
            </div>
            <div class="row" data-aos="fade-up">
                @foreach($recentDogs as $dog)
                    <div class="col-md-3 mb-4">
                        <div class="dog-card">
                            <img src="{{ $dog->avatar_url }}" class="dog-card-img" alt="{{ $dog->name }}">
                            <div class="dog-card-body">
                                <h5 class="fw-bold mb-1">{{ $dog->name }}</h5>
                                <p class="text-muted small mb-2">
                                    <i class="fas fa-tag"></i> {{ $dog->breed }}<br>
                                    <i class="fas fa-map-marker-alt"></i> {{ $dog->city }}
                                </p>
                                <a href="{{ route('dogs.show', $dog) }}" class="btn btn-sm btn-gradient w-100">
                                    Посмотреть анкету
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <!-- Popular Dogs Section -->
    @if($popularDogs->count() > 0)
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold">⭐ Самые популярные</h2>
                <p class="lead">Собаки, которые получают больше всего лайков</p>
            </div>
            <div class="row">
                @foreach($popularDogs as $dog)
                    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="dog-card">
                            <img src="{{ $dog->avatar_url }}" class="dog-card-img" alt="{{ $dog->name }}">
                            <div class="dog-card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="fw-bold mb-0">{{ $dog->name }}</h5>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-heart"></i> {{ $dog->received_likes_count }}
                                    </span>
                                </div>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-tag"></i> {{ $dog->breed }}
                                </p>
                                <a href="{{ route('dogs.show', $dog) }}" class="btn btn-sm btn-gradient w-100">
                                    Посмотреть анкету
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    
    <!-- Popular Breeds Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold text-white">🏷️ Популярные породы</h2>
                <p class="lead text-white">Самые востребованные породы на сервисе</p>
            </div>
            <div class="row justify-content-center">
                @foreach($popularBreeds as $breed)
                    <div class="col-md-2 col-6 mb-3" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 50 }}">
                        <a href="{{ route('dogs.index', ['breed' => $breed->breed]) }}" class="text-decoration-none">
                            <div class="breed-badge text-center">
                                {{ $breed->breed }}
                                <small class="d-block">{{ $breed->total }} собак</small>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <!-- Top Cities Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold">📍 Активные города</h2>
                <p class="lead">Где больше всего ищут пару</p>
            </div>
            <div class="row">
                @foreach($topCities as $city)
                    <div class="col-md-2 col-4 mb-3 text-center" data-aos="fade-up">
                        <i class="fas fa-city fa-3x text-primary mb-2"></i>
                        <h6 class="fw-bold mb-0">{{ $city->city }}</h6>
                        <small class="text-muted">{{ $city->total }} собак</small>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <!-- Random Dogs Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold text-white">🎲 Возможно вам понравятся</h2>
                <p class="lead text-white">Случайные анкеты наших пользователей</p>
            </div>
            <div class="row">
                @foreach($randomDogs as $dog)
                    <div class="col-md-3 mb-4" data-aos="flip-left" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="dog-card">
                            <img src="{{ $dog->avatar_url }}" class="dog-card-img" alt="{{ $dog->name }}">
                            <div class="dog-card-body">
                                <h5 class="fw-bold mb-1">{{ $dog->name }}</h5>
                                <p class="text-muted small">{{ $dog->breed }}, {{ $dog->age }}</p>
                                <a href="{{ route('dogs.show', $dog) }}" class="btn btn-sm btn-outline-gradient w-100" 
                                   style="color: #667eea; border-color: #667eea;">
                                    Посмотреть
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold">💬 Отзывы</h2>
                <p class="lead">Что говорят наши пользователи</p>
            </div>
            <div class="row">
                @foreach($testimonials as $testimonial)
                    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="testimonial-card">
                            <div class="d-flex align-items-center mb-3">
                                <!-- <img src="{{ $testimonial['avatar'] }}" class="testimonial-avatar me-3" 
                                     onerror="this.src='https://via.placeholder.com/70'" alt="{{ $testimonial['name'] }}"> -->
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $testimonial['name'] }}</h6>
                                    <small class="text-muted">{{ $testimonial['dog_name'] }}, {{ $testimonial['dog_breed'] }}</small>
                                </div>
                            </div>
                            <div class="rating mb-2">
                                @for($i = 0; $i < $testimonial['rating']; $i++)
                                    <i class="fas fa-star"></i>
                                @endfor
                            </div>
                            <p class="mb-0">{{ $testimonial['text'] }}</p>
                            <small class="text-muted">{{ date('d.m.Y', strtotime($testimonial['date'])) }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="py-5">
        <div class="container">
            <div class="cta-section" data-aos="zoom-in">
                <h2 class="display-5 fw-bold mb-4">Готовы найти пару?</h2>
                <p class="lead mb-4">Присоединяйтесь к нам и начните поиск уже сегодня!</p>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-dog"></i> Создать анкету бесплатно
                    </a>
                @else
                    <a href="{{ route('dogs.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-search"></i> Начать поиск
                    </a>
                @endguest
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-paw"></i> Жучка и Сучка
                    </h5>
                    <p>Сервис для поиска пары для собак. Тысячи успешных знакомств!</p>
                    <div>
                        <a href="#" class="social-icon"><i class="fab fa-vk"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-telegram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="mb-3">Навигация</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><a href="{{ route('dogs.index') }}">Поиск</a></li>
                        <li><a href="{{ route('about') }}">О нас</a></li>
                        <li><a href="{{ route('rules') }}">Правила</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="mb-3">Пользователям</h6>
                    <ul class="list-unstyled">
                        @guest
                            <li><a href="{{ route('register') }}">Регистрация</a></li>
                            <li><a href="{{ route('login') }}">Вход</a></li>
                        @else
                            @if(!Auth::user()->dog)
                                <li><a href="{{ route('dog.create') }}">Создать анкету</a></li>
                            @endif
                            <li><a href="{{ route('profile.index') }}">Мой профиль</a></li>
                        @endguest
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6 class="mb-3">Контакты</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope"></i> support@zhuchka-suchka.ru</li>
                        <li><i class="fas fa-phone"></i> +7 (999) 123-45-67</li>
                    </ul>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <small>&copy; 2024 Жучка и Сучка. Все права защи