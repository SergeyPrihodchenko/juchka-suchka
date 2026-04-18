<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\Like;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WelcomeController extends Controller
{
    /**
     * Главная страница
     */
    public function index()
    {
        // Статистика для главной
        $totalDogs = Dog::where('is_active', true)->count();
        $totalUsers = User::count();
        $totalLikes = Like::count();
        $totalBreeds = Dog::where('is_active', true)
            ->distinct()
            ->count('breed');
        
        // Последние зарегистрированные собаки (для карусели)
        $recentDogs = Dog::with('user')
            ->where('is_active', true)
            ->latest()
            ->limit(8)
            ->get();
        
        // Самые популярные собаки (по лайкам)
        $popularDogs = Dog::withCount('receivedLikes')
            ->where('is_active', true)
            ->having('received_likes_count', '>', 0)
            ->orderBy('received_likes_count', 'desc')
            ->limit(6)
            ->get();
        
        // Популярные породы
        $popularBreeds = Dog::select('breed', DB::raw('count(*) as total'))
            ->where('is_active', true)
            ->groupBy('breed')
            ->orderBy('total', 'desc')
            ->limit(12)
            ->get();
        
        // Случайные собаки для блока "Возможно вам понравятся"
        $randomDogs = Dog::where('is_active', true)
            ->inRandomOrder()
            ->limit(4)
            ->get();
        
        // Статистика по городам
        $topCities = Dog::select('city', DB::raw('count(*) as total'))
            ->where('is_active', true)
            ->whereNotNull('city')
            ->groupBy('city')
            ->orderBy('total', 'desc')
            ->limit(6)
            ->get();
        
        // Отзывы (можно потом вынести в отдельную таблицу)
        $testimonials = $this->getTestimonials();
        
        return view('welcome', compact(
            'totalDogs',
            'totalUsers', 
            'totalLikes',
            'totalBreeds',
            'recentDogs',
            'popularDogs',
            'popularBreeds',
            'randomDogs',
            'topCities',
            'testimonials'
        ));
    }
    
    /**
     * Страница "О нас"
     */
    public function about()
    {
        $features = [
            [
                'icon' => 'fa-heart',
                'title' => 'Взаимные симпатии',
                'description' => 'Ставьте лайки и получайте уведомления о взаимной симпатии. Контакты открываются только при взаимном интересе.'
            ],
            [
                'icon' => 'fa-shield-alt',
                'title' => 'Безопасность',
                'description' => 'Все анкеты проходят модерацию. Мы заботимся о безопасности ваших питомцев.'
            ],
            [
                'icon' => 'fa-map-marker-alt',
                'title' => 'Поиск по городу',
                'description' => 'Ищите пару рядом с вами. Удобные фильтры по городу, породе и возрасту.'
            ],
            [
                'icon' => 'fa-images',
                'title' => 'Фотогалерея',
                'description' => 'Загружайте несколько фото вашего питомца, чтобы другие могли лучше его узнать.'
            ],
            [
                'icon' => 'fa-chart-line',
                'title' => 'Статистика',
                'description' => 'Отслеживайте количество просмотров и лайков вашей анкеты.'
            ],
            [
                'icon' => 'fa-bell',
                'title' => 'Уведомления',
                'description' => 'Мгновенные уведомления о новых лайках и взаимных симпатиях.'
            ]
        ];
        
        $stats = [
            'dogs' => Dog::where('is_active', true)->count(),
            'breeds' => Dog::distinct()->count('breed'),
            'likes' => Like::count(),
            'mutual' => Like::where('is_mutual', true)->count(),
        ];
        
        return view('about', compact('features', 'stats'));
    }
    
    /**
     * Страница правил
     */
    public function rules()
    {
        $rules = [
            [
                'title' => 'Регистрация',
                'items' => [
                    'Только владельцы собак могут регистрироваться',
                    'Анкета должна содержать真实ную информацию о собаке',
                    'Запрещена регистрация нескольких анкет для одной собаки'
                ]
            ],
            [
                'title' => 'Общение',
                'items' => [
                    'Будьте вежливы с другими пользователями',
                    'Не передавайте личную информацию до взаимной симпатии',
                    'При встрече выбирайте безопасное общественное место'
                ]
            ],
            [
                'title' => 'Здоровье',
                'items' => [
                    'Рекомендуем вакцинировать собак перед вязкой',
                    'Указывайте真实ную информацию о здоровье питомца',
                    'Перед вязкой рекомендуется посетить ветеринара'
                ]
            ],
            [
                'title' => 'Запрещено',
                'items' => [
                    'Размещение ложной информации',
                    'Коммерческое использование сервиса без согласования',
                    'Оскорбление других пользователей',
                    'Публикация неприемлемых фотографий'
                ]
            ]
        ];
        
        return view('rules', compact('rules'));
    }
    
    /**
     * Получить отзывы пользователей
     */
    private function getTestimonials()
    {
        return [
            [
                'name' => 'Анна',
                'dog_name' => 'Рекс',
                'dog_breed' => 'Немецкая овчарка',
                'avatar' => '/images/testimonials/anna.jpg',
                'text' => 'Спасибо сервису! Нашли отличную пару для нашего Рекса. Очень удобный поиск по фильтрам.',
                'rating' => 5,
                'date' => '2024-02-15'
            ],
            [
                'name' => 'Михаил',
                'dog_name' => 'Люси',
                'dog_breed' => 'Лабрадор',
                'avatar' => '/images/testimonials/michael.jpg',
                'text' => 'Отличный сервис! Удобный интерфейс, быстро нашли пару. Взаимные лайки - отличная функция.',
                'rating' => 5,
                'date' => '2024-02-10'
            ],
            [
                'name' => 'Елена',
                'dog_name' => 'Барон',
                'dog_breed' => 'Йоркширский терьер',
                'avatar' => '/images/testimonials/elena.jpg',
                'text' => 'Очень понравилось приложение! Много активных пользователей. Уже нашли пару для Барона.',
                'rating' => 5,
                'date' => '2024-02-05'
            ]
        ];
    }
}