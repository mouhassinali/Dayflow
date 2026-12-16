<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Vérifie que l'utilisateur connecté est un administrateur actif.
     * Reproduit le comportement du garde.php original de DayFlow.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        // Vérifier que l'utilisateur est connecté, est admin et est actif
        if (!$user || $user->role !== 'admin' || $user->statut !== 'actif') {
            // Rediriger vers l'espace utilisateur si connecté mais pas admin
            if ($user) {
                return redirect()->route('user.dashboard');
            }
            // Sinon rediriger vers la connexion
            return redirect()->route('login');
        }
        
        return $next($request);
    }
}
