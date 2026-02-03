<?php

namespace App\Http\Controllers;

// use Illuminate\Contracts\Routing\Registrar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    //
    public function showregister()
    {
        return view('auth.registre');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:250',
            'email' => 'required|email|max:250|unique:users',
            'password' => 'required|confirmed|min:8'
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request['password']),
            'is_active' => true
        ]);
        return redirect('/login')->with('success', 'Compte créé avec succès !');
    }
    public function showlogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        if (Auth::attempt($request->only('email', 'password'))) {
            if (!auth()->user()->is_active) {
                auth()->logout();
                return back()->withErrors(['account' => 'Votre compte est désactivé. Veuillez contacter l\'administrateur.']);
            }
            $request->session()->regenerate();
            return redirect('/index')->with('success', 'Connexion réussie !');
        }
        return back()->withError(['login' => 'Identifiants incorrects']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Déconnexion réussie !');
    }

    public function index()
    {
        return view('books.index');

    }
}
