<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DogController extends Controller
{
    /**
     * Список всех собак (лента для поиска пары)
     */
    public function index(Request $request)
    {
        $myDog = Auth::user()->dog;
        
        $query = Dog::with(['user', 'media'])
            ->where('id', '!=', $myDog->id)
            ->where('is_active', true);
        
        // Фильтры
        if ($request->filled('breed')) {
            $query->where('breed', $request->breed);
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        
        if ($request->filled('size')) {
            $query->where('size', $request->size);
        }
        
        if ($request->filled('age_from')) {
            $query->whereRaw('YEAR(birth_date) <= ?', [date('Y') - $request->age_from]);
        }
        
        if ($request->filled('age_to')) {
            $query->whereRaw('YEAR(birth_date) >= ?', [date('Y') - $request->age_to]);
        }
        
        // Сортировка
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'name_asc':
                $query->orderBy('name');
                break;
            default:
                $query->latest();
        }
        
        $dogs = $query->paginate(12)->withQueryString();
        
        // Для каждого пса проверяем, лайкнул ли его текущий пользователь
        $likedDogIds = Like::where('from_dog_id', $myDog->id)
            ->pluck('to_dog_id')
            ->toArray();
        
        // Статистика для фильтров
        $breeds = Dog::where('is_active', true)->distinct()->pluck('breed');
        $cities = Dog::where('is_active', true)->distinct()->pluck('city');
        
        return view('dogs.index', compact('dogs', 'likedDogIds', 'breeds', 'cities'));
    }

    /**
     * Показать анкету конкретной собаки
     */
    public function show(Dog $dog)
    {
        $myDog = Auth::user()->dog ?? null;
        
        // Если пользователь не авторизован, показываем только базовую информацию
        if (!$myDog) {
            return view('dogs.show', [
                'dog' => $dog,
                'canSeeContacts' => $dog->show_contacts_immediately,
                'isLiked' => false,
                'isMutual' => false,
                'myDog' => null,
            ]);
        }
        
        // Проверяем, лайкнул ли я эту собаку
        $isLiked = Like::where('from_dog_id', $myDog->id)
            ->where('to_dog_id', $dog->id)
            ->exists();
        
        // Проверяем, есть ли взаимный лайк
        $isMutual = Like::where('from_dog_id', $dog->id)
            ->where('to_dog_id', $myDog->id)
            ->exists() && $isLiked;
        
        // Право видеть контакты
        $canSeeContacts = $dog->show_contacts_immediately || $isMutual;
        
        return view('dogs.show', compact(
            'dog', 'myDog', 'isLiked', 'isMutual', 'canSeeContacts'
        ));
    }

    /**
     * Форма создания анкеты собаки (после регистрации)
     */
    public function create()
    {
        // Проверяем, не создал ли пользователь уже анкету
        if (Auth::user()->dog) {
            return redirect()->route('dog.my')
                ->with('error', 'У вас уже есть анкета собаки');
        }
        
        return view('dogs.create');
    }

    /**
     * Сохранение анкеты собаки
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'gender' => 'required|in:male,female',
            'breed' => 'required|string|max:100',
            'birth_date' => 'required|date|before:today',
            'city' => 'required|string|max:100',
            'weight' => 'required|numeric|min:0.5|max:100',
            'description' => 'required|string|min:20|max:2000',
            'show_contacts_immediately' => 'boolean',
            'owner_phone' => 'nullable|string|max:20',
            'owner_email' => 'nullable|email|max:100',
            'is_active' => 'boolean',
            'avatar' => 'required|image|max:5120', // 5MB
            'gallery.*' => 'nullable|image|max:5120',
        ]);
        
        $validated['user_id'] = Auth::id();
        $validated['is_active'] = $request->has('is_active');
        $validated['show_contacts_immediately'] = $request->has('show_contacts_immediately');
        
        $dog = Dog::create($validated);
        
        // Загрузка аватарки
        if ($request->hasFile('avatar')) {
            $dog->addMedia($request->file('avatar'))
                ->toMediaCollection('avatar');
        }
        
        // Загрузка галереи
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $photo) {
                $dog->addMedia($photo)
                    ->toMediaCollection('gallery');
            }
        }
        
        return redirect()->route('dog.my')
            ->with('success', 'Анкета создана! Теперь можно искать пару 🐾');
    }

    /**
     * Моя анкета
     */
    public function myProfile()
    {
        $dog = Auth::user()->dog;
        
        if (!$dog) {
            return redirect()->route('dog.create')
                ->with('info', 'Сначала создайте анкету вашей собаки');
        }
        
        // Статистика лайков
        $likesReceived = $dog->receivedLikes()->count();
        $likesGiven = $dog->givenLikes()->count();
        $mutualLikes = $dog->mutualLikes()->count();
        
        return view('dogs.my-profile', compact('dog', 'likesReceived', 'likesGiven', 'mutualLikes'));
    }

    /**
     * Форма редактирования анкеты
     */
    public function edit()
    {
        $dog = Auth::user()->dog;
        
        if (!$dog) {
            return redirect()->route('dog.create');
        }
        
        return view('dogs.edit', compact('dog'));
    }

    /**
     * Обновление анкеты
     */
    public function update(Request $request)
    {
        $dog = Auth::user()->dog;
        
        if (!$dog) {
            return redirect()->route('dog.create');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'gender' => 'required|in:male,female',
            'breed' => 'required|string|max:100',
            'birth_date' => 'required|date|before:today',
            'city' => 'required|string|max:100',
            'weight' => 'required|numeric|min:0.5|max:100',
            'description' => 'required|string|min:20|max:2000',
            'show_contacts_immediately' => 'boolean',
            'owner_phone' => 'nullable|string|max:20',
            'owner_email' => 'nullable|email|max:100',
            'is_active' => 'boolean',
            'avatar' => 'nullable|image|max:5120',
            'gallery.*' => 'nullable|image|max:5120',
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        $validated['show_contacts_immediately'] = $request->has('show_contacts_immediately');
        
        $dog->update($validated);
        
        // Обновление аватарки
        if ($request->hasFile('avatar')) {
            $dog->clearMediaCollection('avatar');
            $dog->addMedia($request->file('avatar'))
                ->toMediaCollection('avatar');
        }
        
        // Добавление новых фото в галерею
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $photo) {
                $dog->addMedia($photo)
                    ->toMediaCollection('gallery');
            }
        }
        
        return redirect()->route('dog.my')
            ->with('success', 'Анкета обновлена');
    }
    
    /**
     * Удаление фото из галереи
     */
    public function deletePhoto($mediaId)
    {
        $dog = Auth::user()->dog;
        $media = $dog->getMedia('gallery')->where('id', $mediaId)->first();
        
        if ($media) {
            $media->delete();
            return back()->with('success', 'Фото удалено');
        }
        
        return back()->with('error', 'Фото не найдено');
    }
    
    /**
     * Деактивация анкеты
     */
    public function toggleActive()
    {
        $dog = Auth::user()->dog;
        $dog->is_active = !$dog->is_active;
        $dog->save();
        
        $status = $dog->is_active ? 'активирована' : 'деактивирована';
        return back()->with('success', "Анкета {$status}");
    }
}