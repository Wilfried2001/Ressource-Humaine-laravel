<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }
    public function handleLogin(AuthRequest $request)
    {
        // dd($request->only('email','password'));
        $credentials = $request->only(['email', 'password']);
        if (Auth::attempt($credentials)) {  // si un utilisateur avec ses identifiants existe dans la bd alors on le rediriege vers le dashboard
            return redirect()->route('dashboard')->with('success_msg','Utilisateur Connecté');
        } else { // sinon on le redirige vers l'ecran de connexion avec un message d'erreur
            return redirect()->back()->with('error_msg', 'Mot de passe ou email incorrect');
        }
    }
}
