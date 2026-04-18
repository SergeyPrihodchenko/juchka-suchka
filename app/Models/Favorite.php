<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $table = 'favorites';

    protected $fillable = [
        'dog_id',
        'favorite_dog_id',
    ];

    /**
     * Связь с собакой, которая добавила в избранное
     */
    public function dog()
    {
        return $this->belongsTo(Dog::class, 'dog_id');
    }

    /**
     * Связь с собакой, которую добавили в избранное
     */
    public function favoriteDog()
    {
        return $this->belongsTo(Dog::class, 'favorite_dog_id');
    }

    /**
     * Проверка, есть ли уже в избранном
     */
    public static function isFavorited($dogId, $favoriteDogId)
    {
        return self::where('dog_id', $dogId)
            ->where('favorite_dog_id', $favoriteDogId)
            ->exists();
    }
}