<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $table = 'messages';

    protected $fillable = [
        'from_dog_id',
        'to_dog_id',
        'message',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Связь с отправителем
     */
    public function fromDog()
    {
        return $this->belongsTo(Dog::class, 'from_dog_id');
    }

    /**
     * Связь с получателем
     */
    public function toDog()
    {
        return $this->belongsTo(Dog::class, 'to_dog_id');
    }

    /**
     * Отметить сообщение как прочитанное
     */
    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }

    /**
     * Проверка, прочитано ли сообщение
     */
    public function isRead()
    {
        return $this->is_read;
    }

    /**
     * Scope для непрочитанных сообщений
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope для диалога между двумя собаками
     */
    public function scopeBetween($query, $dog1Id, $dog2Id)
    {
        return $query->where(function($q) use ($dog1Id, $dog2Id) {
            $q->where('from_dog_id', $dog1Id)
              ->where('to_dog_id', $dog2Id);
        })->orWhere(function($q) use ($dog1Id, $dog2Id) {
            $q->where('from_dog_id', $dog2Id)
              ->where('to_dog_id', $dog1Id);
        });
    }
}   