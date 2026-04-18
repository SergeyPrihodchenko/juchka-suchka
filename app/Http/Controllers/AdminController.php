<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use App\Models\User;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{    
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_dogs' => Dog::count(),
            'active_dogs' => Dog::where('is_active', true)->count(),
            'total_likes' => Like::count(),
            'mutual_likes' => Like::where('is_mutual', true)->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_dogs_today' => Dog::whereDate('created_at', today())->count(),
        ];
        
        // Последние зарегистрированные собаки
        $recentDogs = Dog::with('user')
            ->latest()
            ->limit(10)
            ->get();
        
        // Топ по лайкам
        $topDogs = Dog::withCount('receivedLikes')
            ->orderBy('received_likes_count', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.dashboard', compact('stats', 'recentDogs', 'topDogs'));
    }
    
    public function dogs(Request $request)
    {
        $query = Dog::with('user');
        
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('breed', 'like', "%{$request->search}%");
        }
        
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $dogs = $query->paginate(20);
        
        return view('admin.dogs', compact('dogs'));
    }
    
    public function toggleDogStatus(Dog $dog)
    {
        $dog->is_active = !$dog->is_active;
        $dog->save();
        
        return back()->with('success', "Статус собаки {$dog->name} изменен");
    }
    
    public function deleteDog(Dog $dog)
    {
        $dogName = $dog->name;
        $dog->delete();
        
        return back()->with('success', "Собака {$dogName} удалена");
    }
    
    public function users()
    {
        $users = User::with('dog')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.users', compact('users'));
    }
    
    public function reports()
    {
        $reports = DB::table('reports')
            ->with('reporter', 'reported')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.reports', compact('reports'));
    }
}