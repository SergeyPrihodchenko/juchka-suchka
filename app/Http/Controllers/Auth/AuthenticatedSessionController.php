<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Показать форму входа
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Обработать запрос на вход
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Перенаправление после входа
        $user = Auth::user();
        
        if ($user->dog) {
            return redirect()->intended(route('dogs.index', absolute: false));
        }
        
        return redirect()->intended(route('dog.create', absolute: false));
    }

    /**
     * Выход из системы
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}