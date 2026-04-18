<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Dog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserDogSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем тестового админа
        $admin = User::create([
            'name' => 'Администратор',
            'email' => 'admin@zhuchka-suchka.ru',
            'password' => Hash::make('password'),
            'phone' => '+7 (999) 111-22-33',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Создаем тестовых пользователей и их собак
        $users = [
            [
                'name' => 'Анна Смирнова',
                'email' => 'anna@test.ru',
                'phone' => '+7 (912) 345-67-89',
                'dog' => [
                    'name' => 'Рекс',
                    'gender' => 'male',
                    'breed' => 'Немецкая овчарка',
                    'birth_date' => '2021-05-15',
                    'city' => 'Москва',
                    'weight' => 35.5,
                    'description' => 'Активный, дружелюбный, отлично ладит с детьми. Ищем суку для вязки. Привит, есть родословная.',
                    'owner_phone' => '+7 (912) 345-67-89',
                    'owner_email' => 'anna@test.ru',
                    'show_contacts_immediately' => false,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                    'pedigree' => 'РКФ №123456',
                ]
            ],
            [
                'name' => 'Михаил Петров',
                'email' => 'mikhail@test.ru',
                'phone' => '+7 (916) 234-56-78',
                'dog' => [
                    'name' => 'Люси',
                    'gender' => 'female',
                    'breed' => 'Лабрадор',
                    'birth_date' => '2022-03-10',
                    'city' => 'Санкт-Петербург',
                    'weight' => 28.0,
                    'description' => 'Добрая, ласковая, любит детей. Ищем кобеля для вязки. Привита, есть ветпаспорт.',
                    'owner_phone' => '+7 (916) 234-56-78',
                    'owner_email' => 'mikhail@test.ru',
                    'show_contacts_immediately' => false,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                    'heat_start_date' => '2024-04-01',
                    'heat_end_date' => '2024-04-20',
                ]
            ],
            [
                'name' => 'Елена Козлова',
                'email' => 'elena@test.ru',
                'phone' => '+7 (921) 567-89-01',
                'dog' => [
                    'name' => 'Барон',
                    'gender' => 'male',
                    'breed' => 'Йоркширский терьер',
                    'birth_date' => '2020-08-20',
                    'city' => 'Новосибирск',
                    'weight' => 3.2,
                    'description' => 'Маленький, но смелый. Любит внимание. Ищем невесту.',
                    'owner_phone' => '+7 (921) 567-89-01',
                    'owner_email' => 'elena@test.ru',
                    'show_contacts_immediately' => true,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                    'pedigree' => 'РКФ №789012',
                ]
            ],
            [
                'name' => 'Дмитрий Иванов',
                'email' => 'dmitry@test.ru',
                'phone' => '+7 (903) 123-45-67',
                'dog' => [
                    'name' => 'Белла',
                    'gender' => 'female',
                    'breed' => 'Хаски',
                    'birth_date' => '2021-11-05',
                    'city' => 'Екатеринбург',
                    'weight' => 22.0,
                    'description' => 'Энергичная, любит активные прогулки. Ищем красивого кобеля.',
                    'owner_phone' => '+7 (903) 123-45-67',
                    'owner_email' => 'dmitry@test.ru',
                    'show_contacts_immediately' => false,
                    'has_vaccinations' => true,
                    'has_chip' => false,
                ]
            ],
            [
                'name' => 'Ольга Сидорова',
                'email' => 'olga@test.ru',
                'phone' => '+7 (909) 876-54-32',
                'dog' => [
                    'name' => 'Чарли',
                    'gender' => 'male',
                    'breed' => 'Французский бульдог',
                    'birth_date' => '2022-07-18',
                    'city' => 'Казань',
                    'weight' => 12.5,
                    'description' => 'Веселый, игривый. Ищем суку для создания семьи.',
                    'owner_phone' => '+7 (909) 876-54-32',
                    'owner_email' => 'olga@test.ru',
                    'show_contacts_immediately' => false,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                ]
            ],
            [
                'name' => 'Игорь Морозов',
                'email' => 'igor@test.ru',
                'phone' => '+7 (911) 222-33-44',
                'dog' => [
                    'name' => 'Грета',
                    'gender' => 'female',
                    'breed' => 'Такса',
                    'birth_date' => '2021-12-01',
                    'city' => 'Нижний Новгород',
                    'weight' => 8.0,
                    'description' => 'Умная, воспитанная. Ищем кобеля для вязки.',
                    'owner_phone' => '+7 (911) 222-33-44',
                    'owner_email' => 'igor@test.ru',
                    'show_contacts_immediately' => true,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                ]
            ],
            [
                'name' => 'Наталья Волкова',
                'email' => 'natalia@test.ru',
                'phone' => '+7 (915) 444-55-66',
                'dog' => [
                    'name' => 'Арчи',
                    'gender' => 'male',
                    'breed' => 'Мопс',
                    'birth_date' => '2023-01-10',
                    'city' => 'Самара',
                    'weight' => 9.5,
                    'description' => 'Очаровательный мопсик, ищет любовь на всю жизнь.',
                    'owner_phone' => '+7 (915) 444-55-66',
                    'owner_email' => 'natalia@test.ru',
                    'show_contacts_immediately' => false,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                ]
            ],
            [
                'name' => 'Сергей Николаев',
                'email' => 'sergey@test.ru',
                'phone' => '+7 (922) 777-88-99',
                'dog' => [
                    'name' => 'Джесси',
                    'gender' => 'female',
                    'breed' => 'Джек рассел терьер',
                    'birth_date' => '2022-09-25',
                    'city' => 'Ростов-на-Дону',
                    'weight' => 7.0,
                    'description' => 'Активная, веселая. Ищем парня для игр и вязки.',
                    'owner_phone' => '+7 (922) 777-88-99',
                    'owner_email' => 'sergey@test.ru',
                    'show_contacts_immediately' => false,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                ]
            ],
            [
                'name' => 'Мария Соколова',
                'email' => 'maria@test.ru',
                'phone' => '+7 (933) 555-11-22',
                'dog' => [
                    'name' => 'Оскар',
                    'gender' => 'male',
                    'breed' => 'Корги',
                    'birth_date' => '2022-02-14',
                    'city' => 'Краснодар',
                    'weight' => 14.0,
                    'description' => 'Корги с отличным характером. Ищем невесту.',
                    'owner_phone' => '+7 (933) 555-11-22',
                    'owner_email' => 'maria@test.ru',
                    'show_contacts_immediately' => true,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                ]
            ],
            [
                'name' => 'Алексей Кузнецов',
                'email' => 'alexey@test.ru',
                'phone' => '+7 (944) 666-33-44',
                'dog' => [
                    'name' => 'Роза',
                    'gender' => 'female',
                    'breed' => 'Пудель',
                    'birth_date' => '2021-06-30',
                    'city' => 'Воронеж',
                    'weight' => 18.0,
                    'description' => 'Красивая, ухоженная. Ищем достойного партнера.',
                    'owner_phone' => '+7 (944) 666-33-44',
                    'owner_email' => 'alexey@test.ru',
                    'show_contacts_immediately' => false,
                    'has_vaccinations' => true,
                    'has_chip' => true,
                ]
            ],
        ];

        foreach ($users as $userData) {
            // Создаем пользователя
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make('password'),
                'phone' => $userData['phone'],
                'role' => 'user',
                'is_active' => true,
            ]);

            // Создаем собаку
            $dogData = $userData['dog'];
            $dogData['user_id'] = $user->id;
            
            // Добавляем поле is_active
            if (!isset($dogData['is_active'])) {
                $dogData['is_active'] = true;
            }
            
            Dog::create($dogData);
        }
    }
}