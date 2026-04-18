<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'reports';

    protected $fillable = [
        'reporter_id',
        'reported_dog_id',
        'reason',
        'description',
        'status', // 'pending', 'resolved', 'rejected'
        'resolved_by',
        'resolved_at',
        'resolution_note',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_REJECTED = 'rejected';

    const STATUSES = [
        self::STATUS_PENDING => 'На рассмотрении',
        self::STATUS_RESOLVED => 'Решена',
        self::STATUS_REJECTED => 'Отклонена',
    ];

    const REASONS = [
        'fake_profile' => 'Фейковая анкета',
        'inappropriate_content' => 'Неприемлемое содержание',
        'spam' => 'Спам',
        'offensive' => 'Оскорбительное поведение',
        'other' => 'Другое',
    ];

    /**
     * Связь с пользователем, который отправил жалобу
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * Связь с собакой, на которую пожаловались
     */
    public function reportedDog()
    {
        return $this->belongsTo(Dog::class, 'reported_dog_id');
    }

    /**
     * Связь с админом, который resolved жалобу
     */
    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    /**
     * Проверка, решена ли жалоба
     */
    public function isResolved()
    {
        return $this->status === self::STATUS_RESOLVED;
    }

    /**
     * Проверка, отклонена ли жалоба
     */
    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Проверка, на рассмотрении ли жалоба
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Scope для жалоб на рассмотрении
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }
}