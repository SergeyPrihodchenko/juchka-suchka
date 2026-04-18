<?php

namespace App\Notifications;

use App\Models\Dog;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MutualLikeNotification extends Notification
{
    use Queueable;
    
    protected $fromDog;
    protected $toDog;
    
    public function __construct(Dog $fromDog, Dog $toDog)
    {
        $this->fromDog = $fromDog;
        $this->toDog = $toDog;
    }
    
    public function via($notifiable)
    {
        return ['database', 'mail'];
    }
    
    public function toArray($notifiable)
    {
        return [
            'message' => "{$this->fromDog->name} лайкнул(а) {$this->toDog->name}! Взаимная симпатия! 🎉",
            'from_dog_id' => $this->fromDog->id,
            'to_dog_id' => $this->toDog->id,
            'type' => 'mutual_like'
        ];
    }
}