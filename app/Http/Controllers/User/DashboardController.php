<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Historique;
use App\Models\Notification;
use App\Models\Tache;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord utilisateur.
     */
    public function index()
    {
        $user = Auth::user();
        $today = now()->toDateString();
        
        // Tâches du jour
        $tachesDuJour = Tache::where('user_id', $user->id)
            ->where('date', $today)
            ->orderBy('heure')
            ->get();
        
        // Statistiques du jour
        $nbTerminees = $tachesDuJour->where('statut', 'terminee')->count();
        $nbEnCours = $tachesDuJour->where('statut', 'en_cours')->count();
        $nbPrevues = $tachesDuJour->where('statut', 'prevue')->count();
        $nbTotalJour = $tachesDuJour->count();
        $productivite = $nbTotalJour > 0 ? round($nbTerminees / $nbTotalJour * 100) : 0;
        
        // Notifications non lues
        $nonLues = Notification::where('user_id', $user->id)
            ->where('lue', 0)
            ->count();
        
        // Dernières notifications
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('date_envoi', 'desc')
            ->limit(15)
            ->get();
        
        return Inertia::render('User/Dashboard', [
            'user' => $user,
            'tachesDuJour' => $tachesDuJour,
            'stats' => [
                'nbTerminees' => $nbTerminees,
                'nbEnCours' => $nbEnCours,
                'nbPrevues' => $nbPrevues,
                'nbTotalJour' => $nbTotalJour,
                'productivite' => $productivite,
            ],
            'notifications' => $notifications,
            'nonLues' => $nonLues,
            'csrf' => csrf_token(),
        ]);
    }
}
