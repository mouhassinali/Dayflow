<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord admin.
     */
    public function index(Request $request)
    {
        // Vérification du rôle admin (double vérification sécurité)
        $user = Auth::user();
        if (!$user || $user->role !== 'admin' || $user->statut !== 'actif') {
            return redirect()->route('user.dashboard');
        }
        
        // Filtres
        $q = trim($request->get('q') ?? '');
        $statut = in_array($request->get('statut') ?? '', ['actif', 'inactif']) ? $request->get('statut') : '';
        $mode = in_array($request->get('mode') ?? '', ['message', 'email']) ? $request->get('mode') : '';
        $filtreActif = ($q !== '' || $statut !== '' || $mode !== '');
        
        // Stats
        $stats = User::where('role', 'utilisateur')
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN statut = "actif" THEN 1 ELSE 0 END) as actifs,
                SUM(CASE WHEN mode_notification = "email" THEN 1 ELSE 0 END) as email,
                SUM(CASE WHEN mode_notification = "message" THEN 1 ELSE 0 END) as message
            ')
            ->first();
        
        // Utilisateurs avec filtres
        $query = User::where('role', 'utilisateur')
            ->selectRaw('users.*, 
                (SELECT COUNT(*) FROM taches WHERE user_id = users.id) as nb_taches
            ');
        
        if ($q !== '') {
            $query->where(function($qry) use ($q) {
                $qry->where('nom', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }
        
        if ($statut !== '') {
            $query->where('statut', $statut);
        }
        
        if ($mode !== '') {
            $query->where('mode_notification', $mode);
        }
        
        $utilisateurs = $query->orderBy('date_inscription', 'desc')
            ->orderBy('id', 'desc')
            ->limit(500)
            ->get();
        
        return Inertia::render('Admin/Dashboard', [
            'admin' => $user,
            'stats' => [
                'total' => (int) $stats->total,
                'actifs' => (int) $stats->actifs,
                'email' => (int) $stats->email,
                'message' => (int) $stats->message,
            ],
            'utilisateurs' => $utilisateurs,
            'q' => $q,
            'statut' => $statut,
            'mode' => $mode,
            'filtreActif' => $filtreActif,
            'csrf' => csrf_token(),
        ]);
    }
}
