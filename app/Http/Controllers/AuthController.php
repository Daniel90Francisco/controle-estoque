<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function store(Request $request)
{
    $dados = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|string|min:8|confirmed'
    ]);

    User::create([
        'name' => $dados['name'],
        'email' => $dados['email'],
        'password' => Hash::make($dados['password'])
    ]);

    return redirect()->route('login')
    ->with('sucesso', 'Usuário cadastrado com sucesso!');
}

    public function login()
{
    return view('auth.login');
}

    public function authenticate(Request $request)
{
    $credenciais = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string'
    ]);

    if (Auth::attempt($credenciais)) {
        $request->session()->regenerate();

        return redirect()->route('produtos.index');
    }

    return back()->withErrors([
        'email' => 'E-mail ou senha incorretos.'
    ])->onlyInput('email');
}

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('login');
}
}

