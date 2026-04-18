<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessagesSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем сообщения между собаками, у которых есть взаимные лайки
        $messages = [
            [
                'message' => 'Привет! Очень понравилась ваша собака!', // Было 'text', стало 'message'
                'from_dog_id' => 1,
                'to_dog_id' => 2,
                'is_read' => true,
                'created_at' => now()->subDays(5),
            ],
            [
                'message' => 'Здравствуйте! Наш Рекс тоже заинтересован :)',
                'from_dog_id' => 2,
                'to_dog_id' => 1,
                'is_read' => true,
                'created_at' => now()->subDays(4),
            ],
            [
                'message' => 'Когда можно встретиться?',
                'from_dog_id' => 1,
                'to_dog_id' => 2,
                'is_read' => true,
                'created_at' => now()->subDays(3),
            ],
            [
                'message' => 'Давайте в выходные в парке?',
                'from_dog_id' => 2,
                'to_dog_id' => 1,
                'is_read' => false,
                'created_at' => now()->subDays(2),
            ],
            [
                'message' => 'Привет! Чарли в восторге от вашей Греты!',
                'from_dog_id' => 5,
                'to_dog_id' => 6,
                'is_read' => true,
                'created_at' => now()->subDays(3),
            ],
            [
                'message' => 'Спасибо! Грета тоже заинтересована. Когда удобно?',
                'from_dog_id' => 6,
                'to_dog_id' => 5,
                'is_read' => true,
                'created_at' => now()->subDays(2),
            ],
            [
                'message' => 'Можно в любой день после 18:00',
                'from_dog_id' => 5,
                'to_dog_id' => 6,
                'is_read' => false,
                'created_at' => now()->subDay(),
            ],
        ];
        
        foreach ($messages as $message) {
            Message::create($message);
        }
    }
}