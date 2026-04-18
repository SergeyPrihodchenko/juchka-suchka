<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DogController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminController;

// Маршруты аутентификации (Laravel Breeze или стандартные)
require __DIR__.'/auth.php'; // <- ЭТА СТРОЧКА ВАЖНА!

// Или если используете Laravel UI:
// Auth::routes();

// Главная страница
Route::get('/', [WelcomeController::class, 'index'])->name('home');
Route::get('/about', [WelcomeController::class, 'about'])->name('about');
Route::get('/rules', [WelcomeController::class, 'rules'])->name('rules');

// Поиск (доступен без авторизации)
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/advanced-search', [SearchController::class, 'advancedSearch'])->name('advanced-search');

// Просмотр анкет (доступен без авторизации)
Route::get('/dogs', [DogController::class, 'index'])->name('dogs.index');
Route::get('/dogs/{dog}', [DogController::class, 'show'])->name('dogs.show');

// Защищенные маршруты (только для авторизованных)
Route::middleware(['auth'])->group(function () {
    // Профиль пользователя
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'deleteAccount'])->name('profile.delete');
    
    // Анкета собаки
    Route::get('/my-dog', [DogController::class, 'myProfile'])->name('dog.my');
    Route::get('/my-dog/create', [DogController::class, 'create'])->name('dog.create');
    Route::post('/my-dog', [DogController::class, 'store'])->name('dog.store');
    Route::get('/my-dog/edit', [DogController::class, 'edit'])->name('dog.edit');
    Route::put('/my-dog', [DogController::class, 'update'])->name('dog.update');
    Route::patch('/my-dog/toggle-active', [DogController::class, 'toggleActive'])->name('dog.toggle-active');
    Route::delete('/my-dog/photo/{mediaId}', [DogController::class, 'deletePhoto'])->name('dog.delete-photo');
    
    // Лайки
    Route::post('/dogs/{dog}/like', [LikeController::class, 'like'])->name('dog.like');
    Route::delete('/dogs/{dog}/like', [LikeController::class, 'unlike'])->name('dog.unlike');
    Route::get('/my-likes', [LikeController::class, 'received'])->name('likes.received');
    Route::get('/mutual-likes', [LikeController::class, 'mutual'])->name('likes.mutual');
    Route::get('/likes/stats', [LikeController::class, 'stats'])->name('likes.stats');
    Route::get('/liked-ids', [LikeController::class, 'getLikedIds'])->name('likes.ids');
    
    // Уведомления
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

// Админские маршруты
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dogs', [AdminController::class, 'dogs'])->name('dogs');
    Route::patch('/dogs/{dog}/toggle', [AdminController::class, 'toggleDogStatus'])->name('dogs.toggle');
    Route::delete('/dogs/{dog}', [AdminController::class, 'deleteDog'])->name('dogs.delete');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});