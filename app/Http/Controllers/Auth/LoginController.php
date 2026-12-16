<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class LoginController extends Controller
{
    /**
     * Afficher la page de connexion.
     */
    public function show()
    {
        return Inertia::render('Auth/Login', [
            'success' => session('success'),
            'status' => session('status'),
        ]);
    }

    /**
     * Traiter la connexion.
     * Reproduit le comportement original : vérification manuelle, 
     * refus des comptes non actifs, redirect selon rôle.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // Vérifier si l'utilisateur existe
        if (!$user) {
            return back()->withErrors(['email' => 'Aucun compte n\'est associé à cette adresse e-mail']);
        }

        // Vérifier le mot de passe
        if (!password_verify($credentials['password'], $user->password)) {
            return back()->withErrors(['password' => 'Mot de passe incorrect']);
        }

        // Vérifier le statut (inactif -> refusé)
        if ($user->statut !== 'actif') {
            return back()->withErrors(['statut' => 'Votre compte n\'est pas activé. Finalisez votre inscription ou contactez l\'administrateur']);
        }

        // Authentifier l'utilisateur avec Laravel
        Auth::login($user, $request->boolean('remember'));

        // Rediriger selon le rôle
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }

    /**
     * Déconnexion.
     */
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté. À bientôt !');
    }
}
