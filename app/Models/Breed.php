<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Breed extends Model
{
    use HasFactory;

    protected $table = 'breeds';

    protected $fillable = [
        'name',
        'group',
        'size',
        'description',
        'origin',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Связь с собаками этой породы
     */
    public function dogs()
    {
        return $this->hasMany(Dog::class, 'breed', 'name');
    }

    /**
     * Scope для активных пород
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Получить популярность породы
     */
    public function getPopularityAttribute()
    {
        return $this->dogs()->active()->count();
    }
}