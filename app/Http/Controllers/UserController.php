<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', Password::defaults()],
        ]);

        $user = User::create([
            'login' => $request->login,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Регистрация прошла успешно!');
    }
    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($request->only('login', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Добро пожаловать!');
        }

        return back()->withErrors([
            'login' => 'Неверные учетные данные.',
        ])->onlyInput('login');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Вы вышли из системы.');
    }

    public function profile()
    {
        $user = Auth::user();
        $postsCount = $user->posts()->count();
        $totalLikes = $user->posts()->sum('likes');
        $totalDislikes = $user->posts()->sum('dislikes');
        $totalViews = $user->posts()->sum('views');
        $recentPosts = $user->posts()->latest()->take(5)->get();

        return view('profile', compact('user', 'postsCount', 'totalLikes', 'totalDislikes', 'totalViews', 'recentPosts'));
    }
}
