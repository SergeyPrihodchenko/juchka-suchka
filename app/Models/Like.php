<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    protected $table = 'likes';

    protected $fillable = [
        'from_dog_id',
        'to_dog_id',
        'is_mutual',
        'viewed_at',
    ];

    protected $casts = [
        'is_mutual' => 'boolean',
        'viewed_at' => 'datetime',
    ];

    /**
     * Связь с собакой, которая поставила лайк
     */
    public function fromDog()
    {
        return $this->belongsTo(Dog::class, 'from_dog_id');
    }

    /**
     * Связь с собакой, которая получила лайк
     */
    public function toDog()
    {
        return $this->belongsTo(Dog::class, 'to_dog_id');
    }

    /**
     * Проверка, является ли лайк новым (непросмотренным)
     */
    public function isNew()
    {
        return is_null($this->viewed_at);
    }

    /**
     * Отметить как просмотренный
     */
    public function markAsViewed()
    {
        if ($this->isNew()) {
            $this->update(['viewed_at' => now()]);
        }
    }

    /**
     * Scope для взаимных лайков
     */
    public function scopeMutual($query)
    {
        return $query->where('is_mutual', true);
    }

    /**
     * Scope для непросмотренных лайков
     */
    public function scopeUnviewed($query)
    {
        return $query->whereNull('viewed_at');
    }

    /**
     * Scope для лайков, полученных конкретной собакой
     */
    public function scopeReceivedBy($query, $dogId)
    {
        return $query->where('to_dog_id', $dogId);
    }

    /**
     * Scope для лайков, поставленных конкретной собакой
     */
    public function scopeGivenBy($query, $dogId)
    {
        return $query->where('from_dog_id', $dogId);
    }
}