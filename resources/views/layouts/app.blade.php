<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Жучка и Сучка') - Поиск пары для собак</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Comfortaa', cursive;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .navbar-brand i {
            color: #ff6b6b;
        }
        
        .card-hover {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .dog-avatar {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #ff6b6b;
        }
        
        .dog-avatar-sm {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
        
        .dog-card-img {
            height: 250px;
            object-fit: cover;
        }
        
        .like-btn {
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .like-btn:hover {
            transform: scale(1.2);
        }
        
        .liked {
            color: #ff4757;
        }
        
        .badge-mutual {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .flash-message {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideIn 0.5s;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .footer {
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        
        .search-filter {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Навигация -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-paw"></i> Жучка и Сучка
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dogs.index') }}">
                                <i class="fas fa-search"></i> Найти пару
                            </a>
                        </li>
                        
                        @if(auth()->user()->dog)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dog.my') }}">
                                    <i class="fas fa-dog"></i> Моя анкета
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('likes.received') }}">
                                    <i class="fas fa-heart"></i> Лайки 
                                    @if($unreadLikesCount ?? 0 > 0)
                                        <span class="badge bg-danger">{{ $unreadLikesCount }}</span>
                                    @endif
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('likes.mutual') }}">
                                    <i class="fas fa-handshake"></i> Симпатии
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link btn btn-primary text-white" href="{{ route('dog.create') }}">
                                    <i class="fas fa-plus"></i> Создать анкету
                                </a>
                            </li>
                        @endif
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.index') }}">
                                    <i class="fas fa-id-card"></i> Мой профиль
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('notifications.index') }}">
                                    <i class="fas fa-bell"></i> Уведомления
                                    @if(auth()->user()->unreadNotifications->count() > 0)
                                        <span class="badge bg-danger">{{ auth()->user()->unreadNotifications->count() }}</span>
                                    @endif
                                </a></li>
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
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Вход</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary text-white" href="{{ route('register') }}">Регистрация</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Flash сообщения -->
    @if(session('success'))
        <div class="flash-message alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="flash-message alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <!-- Основной контент -->
    <main class="py-4">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0">
                <i class="fas fa-heart text-danger"></i> 
                Жучка и Сучка - сервис для поиска пары вашим питомцам
                <i class="fas fa-heart text-danger"></i>
            </p>
            <small class="text-muted">
                © 2024 Все права защищены | 
                <a href="{{ route('about') }}" class="text-light">О нас</a> |
                <a href="{{ route('rules') }}" class="text-light">Правила</a>
            </small>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Автоматическое скрытие flash сообщений
        setTimeout(function() {
            $('.flash-message').fadeOut('slow');
        }, 5000);
        
        // AJAX для лайков
        function likeDog(dogId, button) {
            $.ajax({
                url: '/dogs/' + dogId + '/like',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.mutual) {
                        showMutualModal(response);
                        $(button).find('i').removeClass('far').addClass('fas');
                        $(button).addClass('liked');
                    } else {
                        $(button).find('i').removeClass('far').addClass('fas');
                        $(button).addClass('liked');
                        showToast(response.message, 'success');
                    }
                },
                error: function(xhr) {
                    showToast(xhr.responseJSON.message || 'Ошибка', 'error');
                }
            });
        }
        
        function unlikeDog(dogId, button) {
            $.ajax({
                url: '/dogs/' + dogId + '/like',
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $(button).find('i').removeClass('fas').addClass('far');
                    $(button).removeClass('liked');
                    showToast(response.message, 'success');
                }
            });
        }
        
        function showToast(message, type) {
            const toast = $(`
                <div class="flash-message alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `);
            $('body').append(toast);
            setTimeout(() => toast.fadeOut('slow'), 5000);
        }
        
        function showMutualModal(response) {
            const modal = `
                <div class="modal fade" id="mutualModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title">
                                    <i class="fas fa-heart"></i> Взаимная симпатия!
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <i class="fas fa-handshake fa-4x text-success mb-3"></i>
                                <p class="lead">${response.message}</p>
                                <p>Контакты открыты:</p>
                                <div class="alert alert-info">
                                    <strong>Телефон:</strong> ${response.contact_phone || 'Не указан'}<br>
                                    <strong>Email:</strong> ${response.contact_email || 'Не указан'}
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Отлично!</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            $('body').append(modal);
            $('#mutualModal').modal('show');
            $('#mutualModal').on('hidden.bs.modal', function() {
                $(this).remove();
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>