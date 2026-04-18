<?php

namespace App\Traits;

use App\Notifications\MutualLikeNotification;

trait NotifiableDog
{
    /**
     * Уведомить владельца о взаимном лайке
     */
    public function notifyMutualLike($otherDog)
    {
        if ($this->user) {
            $this->user->notify(new MutualLikeNotification($otherDog, $this));
        }
    }

    /**
     * Уведомить владельца о новом лайке
     */
    public function notifyNewLike($fromDog)
    {
        if ($this->user) {
            // Можно создать отдельное уведомление
            // $this->user->notify(new NewLikeNotification($fromDog, $this));
        }
    }
}