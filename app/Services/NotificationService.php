<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Crée une notification pour un utilisateur et l'envoie par son canal
     * (message dans l'application ou e-mail).
     */
    public static function envoyer(User $user, string $type, string $message, ?int $tacheId = null, $echeance = null): Notification
    {
        $canal = $user->mode_notification === 'email' ? 'email' : 'message';
        $statut = 'envoyee';

        if ($canal === 'email') {
            try {
                $sujet = 'DayFlow — ' . ($type === 'rappel' ? 'Rappel de tâche' : 'Alerte');
                Mail::raw($message, function ($m) use ($user, $sujet) {
                    $m->to($user->email)->subject($sujet);
                });
            } catch (\Throwable $e) {
                $statut = 'echouee';
            }
        }

        return Notification::create([
            'user_id' => $user->id,
            'tache_id' => $tacheId,
            'type' => $type,
            'canal' => $canal,
            'message' => $message,
            'echeance' => $echeance,
            'date_envoi' => now(),
            'statut_envoi' => $statut,
            'tentatives' => 1,
            'lue' => 0,
        ]);
    }
}
