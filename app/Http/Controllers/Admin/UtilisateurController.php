<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UtilisateurController extends Controller
{
    /**
     * Ajouter un utilisateur.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'sexe' => ['required', 'in:homme,femme'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'email' => ['required', 'email', 'string', 'max:255', 'unique:users,email'],
            'telephone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9 ]{8,16}$/'],
            'mode_notification' => ['required', 'in:message,email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'age.min' => 'L\'âge doit être compris entre 1 et 120',
            'age.max' => 'L\'âge doit être compris entre 1 et 120',
            'telephone.regex' => 'Numéro de téléphone invalide (chiffres uniquement)',
        ]);
        
        // Créer l'utilisateur
        User::create([
            'nom' => $validated['nom'],
            'sexe' => $validated['sexe'],
            'age' => (string) $validated['age'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'] ?? '',
            'password' => Hash::make($validated['password']),
            'photo' => '',
            'mode_notification' => $validated['mode_notification'],
            'statut' => 'actif',
            'role' => 'utilisateur',
        ]);
        
        return redirect()->route('admin.dashboard')->with('success', 'Compte de « ' . $validated['nom'] . ' » créé');
    }
    
    /**
     * Supprimer un utilisateur.
     */
    public function destroy(Request $request, $id)
    {
        $admin = Auth::user();
        
        // Vérifier que l'utilisateur à supprimer est bien un utilisateur (pas admin)
        $cible = User::where('id', $id)->where('role', 'utilisateur')->first();
        
        if (!$cible) {
            return redirect()->route('admin.dashboard')->with('error', 'Cet utilisateur est introuvable');
        }
        
        // Ne pas permettre à un admin de se supprimer lui-même
        if ($cible->id === $admin->id) {
            return redirect()->route('admin.dashboard')->with('error', 'Vous ne pouvez pas supprimer votre propre compte');
        }
        
        // Supprimer les données associées
        $photoName = $cible->photo;
        
        DB::transaction(function() use ($id, $cible) {
            DB::table('notification')->where('user_id', $id)->delete();
            DB::table('historique')->where('user_id', $id)->delete();
            DB::table('taches')->where('user_id', $id)->delete();
            DB::table('users')->where('id', $id)->where('role', 'utilisateur')->delete();
        });
        
        // Supprimer la photo si plus aucun utilisateur ne l'utilise
        if ($photoName && $photoName !== '') {
            $otherUsers = User::where('photo', $photoName)->count();
            if ($otherUsers === 0 && Storage::exists('public/uploads/' . $photoName)) {
                Storage::delete('public/uploads/' . $photoName);
            }
        }
        
        return redirect()->route('admin.dashboard')->with('success', 'Compte de « ' . $cible->nom . ' » supprimé');
    }
}
