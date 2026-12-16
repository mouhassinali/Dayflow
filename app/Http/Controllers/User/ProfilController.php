<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    /**
     * Afficher le profil.
     */
    public function index()
    {
        $user = Auth::user();
        
        return Inertia::render('User/Profil', [
            'user' => $user,
            'csrf' => csrf_token(),
        ]);
    }
    
    /**
     * Mettre à jour le profil.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'telephone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9 ]{8,16}$/'],
            'mode_notification' => ['required', 'in:message,email'],
        ], [
            'telephone.regex' => 'Numéro de téléphone invalide (chiffres uniquement)',
        ]);
        
        $user->nom = $validated['nom'];
        $user->age = (string) $validated['age'];
        $user->telephone = $validated['telephone'] ?? '';
        $user->mode_notification = $validated['mode_notification'];
        $user->save();
        
        return redirect()->route('profil')->with('success', 'Paramètres enregistrés. Les prochaines notifications seront envoyées par ' . ($user->mode_notification === 'email' ? 'e-mail' : 'message') . '.');
    }
    
    /**
     * Changer le mot de passe.
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'mdp_actuel' => ['required', 'string'],
            'mdp_nouveau' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'mdp_nouveau.confirmed' => 'Les mots de passe ne sont pas les mêmes',
        ]);
        
        // Vérifier l'ancien mot de passe
        if (!Hash::check($validated['mdp_actuel'], $user->password)) {
            return back()->withErrors(['mdp_actuel' => 'Le mot de passe actuel est incorrect']);
        }
        
        $user->password = Hash::make($validated['mdp_nouveau']);
        $user->save();
        
        return redirect()->route('profil')->with('success', 'Mot de passe modifié');
    }
    
    /**
     * Envoyer une notification de test.
     */
    public function testNotification(Request $request)
    {
        $user = Auth::user();

        $notif = NotificationService::envoyer(
            $user,
            'alerte',
            "Ceci est une notification de test envoyée depuis tes paramètres DayFlow."
        );

        if ($notif->canal === 'email' && $notif->statut_envoi !== 'envoyee') {
            return redirect()->route('profil')->with('error', "Notification enregistrée, mais l'e-mail n'a pas pu être envoyé (serveur de messagerie non configuré). Elle reste visible dans la cloche.");
        }

        return redirect()->route('profil')->with('success', 'Notification de test envoyée ' . ($notif->canal === 'email' ? 'par e-mail.' : 'par message : ouvre la cloche pour la voir.'));
    }
}
