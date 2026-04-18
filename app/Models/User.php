<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role', // 'user' or 'admin'
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Связь с собакой (1:1)
     */
    public function dog()
    {
        return $this->hasOne(Dog::class);
    }

    /**
     * Проверка, является ли пользователь админом
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Проверка, активен ли пользователь
     */
    public function isActive()
    {
        return $this->is_active && $this->dog && $this->dog->is_active;
    }

    /**
     * Уведомления о взаимных лайках
     */
    public function mutualLikeNotifications()
    {
        return $this->notifications()->where('type', 'App\Notifications\MutualLikeNotification');
    }

    /**
     * Получить количество непрочитанных уведомлений о лайках
     */
    public function unreadLikeNotificationsCount()
    {
        return $this->unreadNotifications()
            ->where('type', 'App\Notifications\MutualLikeNotification')
            ->count();
    }
}