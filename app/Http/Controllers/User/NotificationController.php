<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Notifications de l'utilisateur connecté (JSON).
     */
    public function index()
    {
        $userId = Auth::id();

        $items = Notification::where('user_id', $userId)
            ->orderBy('date_envoi', 'desc')
            ->orderBy('id', 'desc')
            ->limit(15)
            ->get()
            ->map(function ($n) {
                return [
                    'id' => (int) $n->id,
                    'type' => $n->type,
                    'canal' => $n->canal,
                    'texte' => $n->message,
                    'date' => $n->date_envoi ? $n->date_envoi->format('Y-m-d H:i:s') : null,
                    'envoi' => $n->statut_envoi,
                    'lue' => (bool) $n->lue,
                ];
            });

        $nonLues = Notification::where('user_id', $userId)
            ->where('lue', 0)
            ->count();

        return response()->json([
            'non_lues' => $nonLues,
            'items' => $items,
        ]);
    }

    /**
     * Marquer toutes les notifications de l'utilisateur comme lues.
     */
    public function markAllRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('lue', 0)
            ->update(['lue' => 1]);

        return response()->json(['ok' => true]);
    }
}
