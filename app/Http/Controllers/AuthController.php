<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    //  Показать форму регистрации
    public function showRegister()
    {
        return view('auth.register');
    }

    //  Обработать регистрацию
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'client', // по умолчанию — клиент
        ]);

        Auth::login($user);
        return redirect()->route('home')->with('success', 'Регистрация успешна!');
    }

    //  Показать форму входа
    public function showLogin()
    {
        return view('auth.login');
    }

    //  Обработать вход
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // 🔹 Перенаправление по роли
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->isMaster()) {
                return redirect()->route('master.dashboard');
            }
            
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Неверный email или пароль'])->withInput();
    }

    //  Выход
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Вы вышли из аккаунта');
    }
}