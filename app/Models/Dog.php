<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Dog extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'dogs';

    protected $fillable = [
        'user_id',
        'name',
        'gender',
        'breed',
        'birth_date',
        'city',
        'weight',
        'description',
        'owner_phone',
        'owner_email',
        'show_contacts_immediately',
        'is_active',
        'has_vaccinations',
        'has_chip',
        'pedigree',
        'health_certificate',
        'heat_start_date', // для сук
        'heat_end_date',
        'views_count',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'show_contacts_immediately' => 'boolean',
        'is_active' => 'boolean',
        'has_vaccinations' => 'boolean',
        'has_chip' => 'boolean',
        'heat_start_date' => 'date',
        'heat_end_date' => 'date',
        'views_count' => 'integer',
    ];

    protected $appends = ['age', 'avatar_url', 'gallery_urls'];

    /**
     * Константы для пола
     */
    const GENDER_MALE = 'male';
    const GENDER_FEMALE = 'female';

    const GENDERS = [
        self::GENDER_MALE => 'Мальчик',
        self::GENDER_FEMALE => 'Девочка',
    ];

    /**
     * Константы для размера
     */
    const SIZE_SMALL = 'small';
    const SIZE_MEDIUM = 'medium';
    const SIZE_LARGE = 'large';

    const SIZES = [
        self::SIZE_SMALL => 'Маленькая (до 10 кг)',
        self::SIZE_MEDIUM => 'Средняя (10-25 кг)',
        self::SIZE_LARGE => 'Крупная (более 25 кг)',
    ];

    /**
     * Связь с владельцем
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Лайки, которые поставила эта собака
     */
    public function givenLikes()
    {
        return $this->hasMany(Like::class, 'from_dog_id');
    }

    /**
     * Лайки, которые получила эта собака
     */
    public function receivedLikes()
    {
        return $this->hasMany(Like::class, 'to_dog_id');
    }

    /**
     * Взаимные лайки (где есть взаимность)
     */
    public function mutualLikes()
    {
        return $this->hasMany(Like::class, 'to_dog_id')->where('is_mutual', true);
    }

    /**
     * Собаки, которым поставил лайк текущий пес
     */
    public function likedDogs()
    {
        return $this->belongsToMany(Dog::class, 'likes', 'from_dog_id', 'to_dog_id')
            ->withTimestamps()
            ->withPivot('is_mutual');
    }

    /**
     * Собаки, которые лайкнули текущего пса
     */
    public function likedByDogs()
    {
        return $this->belongsToMany(Dog::class, 'likes', 'to_dog_id', 'from_dog_id')
            ->withTimestamps()
            ->withPivot('is_mutual');
    }

    /**
     * Получить возраст собаки
     */
    public function getAgeAttribute()
    {
        if (!$this->birth_date) {
            return null;
        }
        
        $age = $this->birth_date->diffInYears(now());
        
        if ($age < 1) {
            $months = $this->birth_date->diffInMonths(now());
            return $months . ' ' . $this->declension($months, ['месяц', 'месяца', 'месяцев']);
        }
        
        return $age . ' ' . $this->declension($age, ['год', 'года', 'лет']);
    }

    /**
     * Получить возраст в годах (число)
     */
    public function getAgeInYearsAttribute()
    {
        return $this->birth_date ? $this->birth_date->diffInYears(now()) : null;
    }

    /**
     * Получить URL аватарки
     */
    public function getAvatarUrlAttribute()
    {
        $avatar = $this->getFirstMediaUrl('avatar');
        
        if (!$avatar) {
            // Дефолтная аватарка в зависимости от пола
            $defaultAvatar = $this->gender === self::GENDER_MALE 
                ? '/images/default-dog-male.png' 
                : '/images/default-dog-female.png';
            
            return asset($defaultAvatar);
        }
        
        return $avatar;
    }

    /**
     * Получить массив URL всех фото галереи
     */
    public function getGalleryUrlsAttribute()
    {
        return $this->getMedia('gallery')->map(function ($media) {
            return $media->getUrl();
        })->toArray();
    }

    /**
     * Получить основное фото для превью
     */
    public function getPreviewImageAttribute()
    {
        return $this->avatar_url;
    }

    /**
     * Проверить, в течке ли сука
     */
    public function isInHeat()
    {
        if ($this->gender !== self::GENDER_FEMALE) {
            return false;
        }
        
        if (!$this->heat_start_date || !$this->heat_end_date) {
            return false;
        }
        
        $now = now();
        return $now->between($this->heat_start_date, $this->heat_end_date);
    }

    /**
     * Получить статус течки для отображения
     */
    public function getHeatStatusAttribute()
    {
        if ($this->gender !== self::GENDER_FEMALE) {
            return null;
        }
        
        if (!$this->heat_start_date || !$this->heat_end_date) {
            return 'Не указано';
        }
        
        if ($this->isInHeat()) {
            $daysLeft = now()->diffInDays($this->heat_end_date, false);
            return "В течке (осталось {$daysLeft} дн.)";
        }
        
        if (now()->lt($this->heat_start_date)) {
            $daysToStart = now()->diffInDays($this->heat_start_date);
            return "Течка начнется через {$daysToStart} дн.";
        }
        
        return 'Течка закончена';
    }

    /**
     * Получить размер собаки на основе веса
     */
    public function getSizeAttribute()
    {
        if ($this->weight <= 10) {
            return self::SIZE_SMALL;
        } elseif ($this->weight <= 25) {
            return self::SIZE_MEDIUM;
        } else {
            return self::SIZE_LARGE;
        }
    }

    /**
     * Получить название размера
     */
    public function getSizeNameAttribute()
    {
        return self::SIZES[$this->size] ?? 'Не указан';
    }

    /**
     * Регистрация медиа-коллекций
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->singleFile()
            ->registerMediaConversions(function (Media $media) {
                $this->addMediaConversion('thumb')
                    ->width(200)
                    ->height(200)
                    ->sharpen(10);
                
                $this->addMediaConversion('medium')
                    ->width(400)
                    ->height(400)
                    ->sharpen(10);
            });
        
        $this->addMediaCollection('gallery')
            ->registerMediaConversions(function (Media $media) {
                $this->addMediaConversion('thumb')
                    ->width(150)
                    ->height(150)
                    ->sharpen(10);
                
                $this->addMediaConversion('medium')
                    ->width(600)
                    ->height(600)
                    ->sharpen(10);
            });
    }

    /**
     * Scope для фильтрации по полу
     */
    public function scopeGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * Scope для фильтрации по породе
     */
    public function scopeBreed($query, $breed)
    {
        return $query->where('breed', 'like', "%{$breed}%");
    }

    /**
     * Scope для фильтрации по городу
     */
    public function scopeCity($query, $city)
    {
        return $query->where('city', 'like', "%{$city}%");
    }

    /**
     * Scope для активных собак
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope для поиска по имени или породе
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('breed', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }

    /**
     * Вспомогательная функция для склонения
     */
    private function declension($number, $titles)
    {
        $cases = [2, 0, 1, 1, 1, 2];
        return $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
    }

    /**
     * Увеличить счетчик просмотров
     */
    public function incrementViews()
    {
        $this->increment('views_count');
    }
}