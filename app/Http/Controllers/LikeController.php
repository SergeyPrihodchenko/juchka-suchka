<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\Like;
use App\Models\MutualLike;
use App\Notifications\MutualLikeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LikeController extends Controller
{
    /**
     * Поставить лайк собаке
     */
    public function like(Dog $dog)
    {
        $myDog = Auth::user()->dog;
        
        // Нельзя лайкнуть себя
        if ($myDog->id === $dog->id) {
            return response()->json([
                'success' => false,
                'message' => 'Нельзя лайкнуть самого себя'
            ], 422);
        }
        
        // Проверяем, не лайкнули ли уже
        $existingLike = Like::where('from_dog_id', $myDog->id)
            ->where('to_dog_id', $dog->id)
            ->first();
        
        if ($existingLike) {
            return response()->json([
                'success' => false,
                'message' => 'Вы уже лайкнули эту собаку'
            ], 422);
        }
        
        // Создаем лайк
        $like = Like::create([
            'from_dog_id' => $myDog->id,
            'to_dog_id' => $dog->id,
            'is_mutual' => false
        ]);
        
        // Проверяем взаимность (если целевая собака уже лайкнула нас)
        $mutual = Like::where('from_dog_id', $dog->id)
            ->where('to_dog_id', $myDog->id)
            ->exists();
        
        if ($mutual) {
            // Обновляем оба лайка как взаимные
            Like::where('from_dog_id', $myDog->id)
                ->where('to_dog_id', $dog->id)
                ->update(['is_mutual' => true]);
            
            Like::where('from_dog_id', $dog->id)
                ->where('to_dog_id', $myDog->id)
                ->update(['is_mutual' => true]);
            
            // Отправляем уведомление владельцу собаки
            $dog->user->notify(new MutualLikeNotification($myDog, $dog));
            
            return response()->json([
                'success' => true,
                'mutual' => true,
                'message' => 'Взаимный лайк! 🎉 Контакты открыты!',
                'contact_phone' => $dog->owner_phone,
                'contact_email' => $dog->owner_email
            ]);
        }
        
        return response()->json([
            'success' => true,
            'mutual' => false,
            'message' => 'Лайк поставлен! 🐾'
        ]);
    }
    
    /**
     * Убрать лайк
     */
    public function unlike(Dog $dog)
    {
        $myDog = Auth::user()->dog;
        
        $like = Like::where('from_dog_id', $myDog->id)
            ->where('to_dog_id', $dog->id)
            ->first();
        
        if ($like) {
            // Проверяем, был ли взаимный лайк
            $wasMutual = $like->is_mutual;
            
            $like->delete();
            
            // Если был взаимный, обновляем статус у второго лайка
            if ($wasMutual) {
                Like::where('from_dog_id', $dog->id)
                    ->where('to_dog_id', $myDog->id)
                    ->update(['is_mutual' => false]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Лайк убран'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Лайк не найден'
        ], 404);
    }
    
    /**
     * Список полученных лайков (кто лайкнул меня)
     */
    public function received()
    {
        $myDog = Auth::user()->dog;
        
        $receivedLikes = Like::with(['fromDog' => function($q) {
                $q->with('media');
            }])
            ->where('to_dog_id', $myDog->id)
            ->where('is_mutual', false)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('likes.received', compact('receivedLikes'));
    }
    
    /**
     * Список взаимных лайков (симпатии)
     */
    public function mutual()
    {
        $myDog = Auth::user()->dog;
        
        $mutualLikes = Like::with(['fromDog' => function($q) {
                $q->with('media', 'user');
            }])
            ->where('to_dog_id', $myDog->id)
            ->where('is_mutual', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Также получаем лайки, которые я поставил и они взаимные
        $myMutualLikes = Like::with(['toDog' => function($q) {
                $q->with('media', 'user');
            }])
            ->where('from_dog_id', $myDog->id)
            ->where('is_mutual', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('likes.mutual', compact('mutualLikes', 'myMutualLikes'));
    }
    
    /**
     * Статистика лайков для дашборда
     */
    public function stats()
    {
        $myDog = Auth::user()->dog;
        
        $stats = [
            'likes_given' => Like::where('from_dog_id', $myDog->id)->count(),
            'likes_received' => Like::where('to_dog_id', $myDog->id)->count(),
            'mutual_likes' => Like::where('to_dog_id', $myDog->id)
                ->where('is_mutual', true)
                ->count(),
            'new_likes' => Like::where('to_dog_id', $myDog->id)
                ->where('is_mutual', false)
                ->whereNull('viewed_at')
                ->count(),
        ];
        
        // Отмечаем как просмотренные
        Like::where('to_dog_id', $myDog->id)
            ->whereNull('viewed_at')
            ->update(['viewed_at' => now()]);
        
        return response()->json($stats);
    }
    
    /**
     * Получить список ID собак, которым поставил лайк текущий пользователь
     */
    public function getLikedIds()
    {
        $myDog = Auth::user()->dog;
        
        $likedIds = Like::where('from_dog_id', $myDog->id)
            ->pluck('to_dog_id')
            ->toArray();
        
        return response()->json($likedIds);
    }
}