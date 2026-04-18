<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $dog = $user->dog;
        
        return view('profile.index', compact('user', 'dog'));
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);
        
        $user->update($validated);
        
        return back()->with('success', 'Профиль обновлен');
    }
    
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);
        
        Auth::user()->update([
            'password' => Hash::make($validated['password'])
        ]);
        
        return back()->with('success', 'Пароль обновлен');
    }
    
    public function deleteAccount()
    {
        $user = Auth::user();
        
        // Удаляем связанные данные
        if ($user->dog) {
            $user->dog->clearMediaCollection('avatar');
            $user->dog->clearMediaCollection('gallery');
            $user->dog->delete();
        }
        
        $user->delete();
        
        Auth::logout();
        
        return redirect('/')->with('success', 'Аккаунт удален');
    }
}