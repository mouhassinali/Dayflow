<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AlerteController extends Controller
{
    /**
     * Page Alertes : suivi des 100 dernières alertes envoyées.
     */
    public function index()
    {
        $admin = Auth::user();

        $alertes = Notification::query()
            ->from('notification as n')
            ->join('users as u', 'u.id', '=', 'n.user_id')
            ->where('n.type', 'alerte')
            ->orderBy('n.date_envoi', 'desc')
            ->orderBy('n.id', 'desc')
            ->limit(100)
            ->get([
                'n.id', 'n.canal', 'n.message', 'n.date_envoi',
                'n.statut_envoi', 'n.tentatives', 'n.lue', 'u.nom',
            ]);

        $nbEchecs = Notification::where('type', 'alerte')
            ->where('statut_envoi', 'echouee')
            ->count();

        return Inertia::render('Admin/Alertes', [
            'admin' => $admin,
            'alertes' => $alertes,
            'nbEchecs' => $nbEchecs,
        ]);
    }

    /**
     * Envoyer une alerte aux utilisateurs sélectionnés.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ], [
            'message.required' => "Veuillez écrire un message (500 caractères max)",
            'message.max' => "Veuillez écrire un message (500 caractères max)",
            'ids.required' => "Aucun destinataire sélectionné",
            'ids.min' => "Aucun destinataire sélectionné",
        ]);

        $ids = array_slice(array_values(array_unique($validated['ids'])), 0, 500);

        // Seuls les comptes "utilisateur" actifs reçoivent l'alerte
        $destinataires = User::where('role', 'utilisateur')
            ->where('statut', 'actif')
            ->whereIn('id', $ids)
            ->get();

        $envoyees = 0;
        $echecs = 0;
        foreach ($destinataires as $user) {
            $notif = NotificationService::envoyer($user, 'alerte', $validated['message']);
            $envoyees++;
            if ($notif->statut_envoi === 'echouee') {
                $echecs++;
            }
        }

        if ($envoyees === 0) {
            return redirect()->route('admin.dashboard')
                ->with('error', "Aucune alerte envoyée (destinataires inactifs ou introuvables)");
        }

        $message = "Alerte envoyée à " . $envoyees . " utilisateur" . ($envoyees > 1 ? 's' : '');
        if ($echecs > 0) {
            $message .= " — " . $echecs . " envoi" . ($echecs > 1 ? 's' : '') . " par e-mail en échec";
        }

        return redirect()->route('admin.dashboard')->with('success', $message);
    }

    /**
     * Relancer les envois d'e-mail échoués (24 dernières heures, max 3 tentatives).
     */
    public function retry()
    {
        $notifs = Notification::where('statut_envoi', 'echouee')
            ->where('canal', 'email')
            ->where('tentatives', '<', 3)
            ->where('date_envoi', '>=', now()->subDay())
            ->limit(100)
            ->get();

        $relances = 0;
        foreach ($notifs as $n) {
            $user = User::find($n->user_id);
            if (!$user) {
                continue;
            }
            $ok = true;
            try {
                $sujet = 'DayFlow — ' . ($n->type === 'rappel' ? 'Rappel de tâche' : 'Alerte');
                \Illuminate\Support\Facades\Mail::raw($n->message, function ($m) use ($user, $sujet) {
                    $m->to($user->email)->subject($sujet);
                });
            } catch (\Throwable $e) {
                $ok = false;
            }
            $n->statut_envoi = $ok ? 'envoyee' : 'echouee';
            $n->tentatives = $n->tentatives + 1;
            $n->save();
            if ($ok) {
                $relances++;
            }
        }

        $message = $relances > 0
            ? $relances . " envoi" . ($relances > 1 ? 's' : '') . " relancé" . ($relances > 1 ? 's' : '') . " avec succès"
            : "Aucun envoi n'a pu être relancé pour le moment";

        return redirect()->route('admin.alertes')->with('success', $message);
    }
}
