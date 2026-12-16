<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Historique;
use App\Models\Tache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TachesController extends Controller
{
    /**
     * Afficher la liste des tâches.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Récupérer toutes les tâches
        $taches = Tache::where('user_id', $user->id)
            ->orderBy('date')
            ->orderBy('heure')
            ->orderBy('id')
            ->get();
        
        // Statistiques globales
        $compte = [
            'toutes' => $taches->count(),
            'prevue' => $taches->where('statut', 'prevue')->count(),
            'en_cours' => $taches->where('statut', 'en_cours')->count(),
            'terminee' => $taches->where('statut', 'terminee')->count(),
        ];
        
        // Filtre
        $filtres = ['toutes' => 'Toutes', 'prevue' => 'Prévues', 'en_cours' => 'En cours', 'terminee' => 'Terminées'];
        $filtre = in_array($request->get('filtre'), array_keys($filtres)) ? $request->get('filtre') : 'toutes';
        
        // Tâches filtrées et groupées par date
        $tachesFiltrees = $filtre === 'toutes' 
            ? $taches 
            : $taches->where('statut', $filtre);
        
        $groupes = [];
        foreach ($tachesFiltrees as $tache) {
            $groupes[$tache->date->format('Y-m-d')][] = $tache;
        }
        
        // Dates spéciales
        $today = now()->toDateString();
        $demain = now()->addDay()->toDateString();
        $hier = now()->subDay()->toDateString();
        
        return Inertia::render('User/Taches', [
            'user' => $user,
            'taches' => $taches,
            'compte' => $compte,
            'filtres' => $filtres,
            'filtre' => $filtre,
            'groupes' => $groupes,
            'today' => $today,
            'demain' => $demain,
            'hier' => $hier,
            'csrf' => csrf_token(),
        ]);
    }
    
    /**
     * Ajouter une tâche.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'date_tache' => ['required', 'date'],
            'heure' => ['nullable', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
        ]);
        
        $user = Auth::user();
        
        $tache = Tache::create([
            'user_id' => $user->id,
            'nom' => $validated['titre'],
            'description' => $validated['description'] ?? '',
            'date' => $validated['date_tache'],
            'heure' => $validated['heure'] ?? '00:00',
            'statut' => 'prevue',
        ]);
        
        // Enregistrer dans l'historique
        Historique::create([
            'user_id' => $user->id,
            'action' => 'ajout',
            'tache_nom' => $validated['titre'],
            'details' => 'Prévue le ' . now()->parse($validated['date_tache'])->format('d/m/Y') . 
                (isset($validated['heure']) && $validated['heure'] !== '' ? ' à ' . $validated['heure'] : ''),
        ]);
        
        $page = $request->input('page', 'taches');
        $filtre = $request->input('filtre', 'toutes');
        
        $route = $page === 'index' ? 'user.dashboard' : "user.{$page}";
        $params = ($page !== 'index' && $filtre !== 'toutes') ? ['filtre' => $filtre] : [];

        return redirect()->route($route, $params)
            ->with('success', 'Tâche ajoutée !');
    }
    
    /**
     * Mettre à jour une tâche (modification ou changement de statut).
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $tache = Tache::where('id', $id)->where('user_id', $user->id)->first();
        
        if (!$tache) {
            return back()->withErrors(['error' => 'Cette tâche est introuvable']);
        }
        
        $action = $request->input('action', 'modifier');
        
        if ($action === 'statut') {
            // Changement de statut
            $statut = $request->input('statut');
            $libelles = [
                'prevue' => "Tâche remise dans les tâches prévues",
                'en_cours' => "Tâche démarrée !",
                'terminee' => "Bravo, tâche terminée !"
            ];
            
            if (!isset($libelles[$statut])) {
                return back()->withErrors(['error' => 'Statut inconnu, veuillez réessayer']);
            }
            
            $ancienStatut = $tache->statut;
            $tache->statut = $statut;
            $tache->save();
            
            // Enregistrer l'historique si le statut a changé
            if ($statut !== $ancienStatut) {
                Historique::create([
                    'user_id' => $user->id,
                    'action' => 'statut',
                    'tache_nom' => $tache->nom,
                    'details' => libelleStatut($ancienStatut) . ' → ' . libelleStatut($statut),
                ]);
            }
            
            $page = $request->input('page', 'taches');
            $filtre = $request->input('filtre', 'toutes');
            $route = $page === 'index' ? 'user.dashboard' : "user.{$page}";
            $params = ($page !== 'index' && $filtre !== 'toutes') ? ['filtre' => $filtre] : [];

            return redirect()->route($route, $params)->with('success', $libelles[$statut]);
        }
        
        // Modification complète
        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'date_tache' => ['required', 'date'],
            'heure' => ['nullable', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
        ]);
        
        $anciensChamps = [
            'nom' => $tache->nom,
            'description' => $tache->description,
            'date' => $tache->date,
            'heure' => $tache->heure,
        ];
        
        $tache->nom = $validated['titre'];
        $tache->description = $validated['description'] ?? '';
        $tache->date = $validated['date_tache'];
        $tache->heure = $validated['heure'] ?? '00:00';
        $tache->save();
        
        // Déterminer les champs modifiés pour l'historique
        $modifies = [];
        if ($validated['titre'] !== $anciensChamps['nom']) $modifies[] = 'titre';
        if (($validated['description'] ?? '') !== $anciensChamps['description']) $modifies[] = 'description';
        if ($validated['date_tache'] !== $anciensChamps['date']) $modifies[] = 'date';
        $nouvelleHeure = $validated['heure'] ?? '00:00';
        if ($nouvelleHeure !== substr($anciensChamps['heure'], 0, 5)) $modifies[] = 'heure';
        
        if (!empty($modifies)) {
            Historique::create([
                'user_id' => $user->id,
                'action' => 'modification',
                'tache_nom' => $validated['titre'],
                'details' => 'Modifié : ' . implode(', ', $modifies),
            ]);
        }
        
        $page = $request->input('page', 'taches');
        $filtre = $request->input('filtre', 'toutes');
        
        $route = $page === 'index' ? 'user.dashboard' : "user.{$page}";
        $params = ($page !== 'index' && $filtre !== 'toutes') ? ['filtre' => $filtre] : [];

        return redirect()->route($route, $params)
            ->with('success', 'Tâche modifiée');
    }
    
    /**
     * Supprimer une tâche.
     */
    public function destroy(Request $request, $id)
    {
        $user = Auth::user();
        $tache = Tache::where('id', $id)->where('user_id', $user->id)->first();
        
        if (!$tache) {
            return back()->withErrors(['error' => 'Cette tâche est introuvable']);
        }
        
        $nomTache = $tache->nom;
        $dateTache = $tache->date;
        
        $tache->delete();
        
        // Enregistrer dans l'historique
        Historique::create([
            'user_id' => $user->id,
            'action' => 'suppression',
            'tache_nom' => $nomTache,
            'details' => 'Était prévue le ' . now()->parse($dateTache)->format('d/m/Y'),
        ]);
        
        $page = $request->input('page', 'taches');
        $filtre = $request->input('filtre', 'toutes');
        
        $route = $page === 'index' ? 'user.dashboard' : "user.{$page}";
        $params = ($page !== 'index' && $filtre !== 'toutes') ? ['filtre' => $filtre] : [];

        return redirect()->route($route, $params)
            ->with('success', 'Tâche « ' . $nomTache . ' » supprimée');
    }
}

/**
 * Fonction utilitaire pour les libellés de statut.
 */
function libelleStatut($statut)
{
    $l = ['prevue' => 'Prévue', 'en_cours' => 'En cours', 'terminee' => 'Terminée'];
    return $l[$statut] ?? $statut;
}
