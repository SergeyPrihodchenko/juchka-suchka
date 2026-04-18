<?php

namespace Database\Seeders;

use App\Models\Dog;
use App\Models\Like;
use Illuminate\Database\Seeder;

class LikesSeeder extends Seeder
{
    public function run(): void
    {
        $dogs = Dog::all();
        
        if ($dogs->count() < 2) {
            return;
        }
        
        // Создаем случайные лайки между собаками
        $likesData = [
            // Рекс (id:1) лайкает Люси
            ['from_dog_id' => 1, 'to_dog_id' => 2, 'is_mutual' => false],
            // Люси лайкает Рекса (взаимно)
            ['from_dog_id' => 2, 'to_dog_id' => 1, 'is_mutual' => false],
            
            // Барон лайкает Беллу
            ['from_dog_id' => 3, 'to_dog_id' => 4, 'is_mutual' => false],
            // Чарли лайкает Грету
            ['from_dog_id' => 5, 'to_dog_id' => 6, 'is_mutual' => false],
            // Грета лайкает Чарли (взаимно)
            ['from_dog_id' => 6, 'to_dog_id' => 5, 'is_mutual' => false],
            
            // Арчи лайкает Джесси
            ['from_dog_id' => 7, 'to_dog_id' => 8, 'is_mutual' => false],
            // Оскар лайкает Розу
            ['from_dog_id' => 9, 'to_dog_id' => 10, 'is_mutual' => false],
            // Роза лайкает Оскара (взаимно)
            ['from_dog_id' => 10, 'to_dog_id' => 9, 'is_mutual' => false],
            
            // Дополнительные лайки
            ['from_dog_id' => 1, 'to_dog_id' => 4, 'is_mutual' => false],
            ['from_dog_id' => 2, 'to_dog_id' => 5, 'is_mutual' => false],
            ['from_dog_id' => 3, 'to_dog_id' => 7, 'is_mutual' => false],
            ['from_dog_id' => 4, 'to_dog_id' => 8, 'is_mutual' => false],
            ['from_dog_id' => 5, 'to_dog_id' => 9, 'is_mutual' => false],
            ['from_dog_id' => 6, 'to_dog_id' => 10, 'is_mutual' => false],
            ['from_dog_id' => 7, 'to_dog_id' => 1, 'is_mutual' => false],
            ['from_dog_id' => 8, 'to_dog_id' => 2, 'is_mutual' => false],
            ['from_dog_id' => 9, 'to_dog_id' => 3, 'is_mutual' => false],
            ['from_dog_id' => 10, 'to_dog_id' => 4, 'is_mutual' => false],
        ];
        
        foreach ($likesData as $like) {
            // Проверяем, существует ли уже такой лайк
            $exists = Like::where('from_dog_id', $like['from_dog_id'])
                ->where('to_dog_id', $like['to_dog_id'])
                ->exists();
            
            if (!$exists) {
                Like::create($like);
            }
        }
        
        // Обновляем статус взаимных лайков
        $this->updateMutualLikes();
    }
    
    private function updateMutualLikes(): void
    {
        // Находим все пары с взаимными лайками
        $likes = Like::all();
        
        foreach ($likes as $like) {
            $mutual = Like::where('from_dog_id', $like->to_dog_id)
                ->where('to_dog_id', $like->from_dog_id)
                ->exists();
            
            if ($mutual && !$like->is_mutual) {
                $like->update(['is_mutual' => true]);
            }
        }
    }
}