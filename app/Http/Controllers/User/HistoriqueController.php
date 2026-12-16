<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Historique;
use App\Models\Tache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class HistoriqueController extends Controller
{
    /**
     * Afficher l'historique.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Déterminer la vue : actions ou taches passées
        $vue = $request->get('vue') === 'taches' ? 'taches' : 'actions';
        
        // Filtres
        $filtres = ['toutes' => 'Toutes', 'ajout' => 'Ajouts', 'modification' => 'Modifications', 'statut' => 'Statuts', 'suppression' => 'Suppressions'];
        $filtre = in_array($request->get('filtre'), array_keys($filtres)) ? $request->get('filtre') : 'toutes';
        
        if ($vue === 'taches') {
            // Tâches passées (date < aujourd'hui)
            $passees = Tache::where('user_id', $user->id)
                ->where('date', '<', now()->toDateString())
                ->orderBy('date', 'desc')
                ->orderBy('heure', 'desc')
                ->orderBy('id', 'desc')
                ->limit(200)
                ->get();
            
            // Regrouper par date
            $groupes = [];
            foreach ($passees as $t) {
                $groupes[$t->date->format('Y-m-d')][] = $t;
            }
            
            return Inertia::render('User/Historique', [
                'user' => $user,
                'vue' => 'taches',
                'passees' => $passees,
                'groupes' => $groupes,
                'filtres' => null,
                'filtre' => null,
                'csrf' => csrf_token(),
            ]);
        }
        
        // Historique des actions
        $query = Historique::where('user_id', $user->id);
        
        if ($filtre !== 'toutes') {
            $query->where('action', $filtre);
        }
        
        $actions = $query->orderBy('date_action', 'desc')
            ->orderBy('id', 'desc')
            ->limit(200)
            ->get();
        
        // Regrouper par jour
        $groupes = [];
        foreach ($actions as $a) {
            $jour = $a->date_action->format('Y-m-d');
            $groupes[$jour][] = $a;
        }
        
        return Inertia::render('User/Historique', [
            'user' => $user,
            'vue' => 'actions',
            'actions' => $actions,
            'groupes' => $groupes,
            'filtres' => $filtres,
            'filtre' => $filtre,
            'csrf' => csrf_token(),
        ]);
    }
}
