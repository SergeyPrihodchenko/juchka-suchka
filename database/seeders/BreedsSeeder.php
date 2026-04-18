<?php

namespace Database\Seeders;

use App\Models\Breed;
use Illuminate\Database\Seeder;

class BreedsSeeder extends Seeder
{
    public function run(): void
    {
        $breeds = [
            ['name' => 'Немецкая овчарка', 'group' => 'Пастушьи', 'size' => 'large', 'origin' => 'Германия'],
            ['name' => 'Лабрадор', 'group' => 'Ретриверы', 'size' => 'large', 'origin' => 'Канада'],
            ['name' => 'Йоркширский терьер', 'group' => 'Терьеры', 'size' => 'small', 'origin' => 'Англия'],
            ['name' => 'Хаски', 'group' => 'Шпицы', 'size' => 'medium', 'origin' => 'Россия'],
            ['name' => 'Французский бульдог', 'group' => 'Бульдоги', 'size' => 'small', 'origin' => 'Франция'],
            ['name' => 'Такса', 'group' => 'Гончие', 'size' => 'small', 'origin' => 'Германия'],
            ['name' => 'Мопс', 'group' => 'Декоративные', 'size' => 'small', 'origin' => 'Китай'],
            ['name' => 'Джек рассел терьер', 'group' => 'Терьеры', 'size' => 'small', 'origin' => 'Англия'],
            ['name' => 'Корги', 'group' => 'Пастушьи', 'size' => 'medium', 'origin' => 'Уэльс'],
            ['name' => 'Пудель', 'group' => 'Декоративные', 'size' => 'medium', 'origin' => 'Франция'],
            ['name' => 'Ротвейлер', 'group' => 'Молоссы', 'size' => 'large', 'origin' => 'Германия'],
            ['name' => 'Чихуахуа', 'group' => 'Декоративные', 'size' => 'small', 'origin' => 'Мексика'],
            ['name' => 'Шпиц', 'group' => 'Шпицы', 'size' => 'small', 'origin' => 'Германия'],
            ['name' => 'Боксер', 'group' => 'Молоссы', 'size' => 'large', 'origin' => 'Германия'],
        ];
        
        foreach ($breeds as $breed) {
            Breed::create($breed);
        }
    }
}