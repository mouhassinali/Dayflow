<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class RegisterController extends Controller
{
    /**
     * Afficher la page d'inscription.
     */
    public function show()
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Traiter l'inscription.
     * Reproduit le comportement original : validation complète, vérification photo,
     * nom aléatoire pour la photo, compte actif immédiatement (FedaPay pas encore branché).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'sexe' => ['required', 'in:homme,femme'],
            'age' => ['required', 'integer', 'min:1', 'max:120'],
            'email' => ['required', 'email', 'string', 'max:255', 'unique:users,email'],
            'telephone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9 ]{8,16}$/'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'photo' => ['required', 'image', 'mimes:png,jpg,webp', 'max:2048'], // 2MB max
        ], [
            'age.min' => 'L\'âge doit être compris entre 1 et 120',
            'age.max' => 'L\'âge doit être compris entre 1 et 120',
            'telephone.regex' => 'Numéro de téléphone invalide (chiffres uniquement)',
            'password.confirmed' => 'Les mots de passe ne sont pas les mêmes',
            'photo.mimes' => 'La photo doit être une image PNG, JPG ou WEBP',
            'photo.max' => 'La photo est trop lourde (2 Mo maximum)',
        ]);

        // Vérifier le contenu réel du fichier (MIME check)
        $file = $request->file('photo');
        $mime = $file->getMimeType();
        $allowedMimes = ['image/png', 'image/jpeg', 'image/webp'];
        
        if (!in_array($mime, $allowedMimes)) {
            return back()->withErrors(['photo' => 'La photo doit être une image PNG, JPG ou WEBP']);
        }

        // Vérifier que c'est une vraie image
        $imageInfo = getimagesize($file->getPathname());
        if ($imageInfo === false) {
            return back()->withErrors(['photo' => 'La photo doit être une image PNG, JPG ou WEBP']);
        }

        // Générer un nom aléatoire pour la photo
        $extension = match ($mime) {
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            default => 'jpg',
        };
        $photoName = Str::random(24) . '.' . $extension;

        // Sauvegarder la photo dans public/uploads (même emplacement que l'application d'origine)
        if (!is_dir(public_path('uploads'))) {
            mkdir(public_path('uploads'), 0775, true);
        }
        $file->move(public_path('uploads'), $photoName);

        // Créer l'utilisateur
        $user = User::create([
            'nom' => $validated['nom'],
            'sexe' => $validated['sexe'],
            'age' => (string) $validated['age'], // Conservé en string pour compatibilité SQL originale
            'email' => $validated['email'],
            'telephone' => $validated['telephone'] ?? '',
            'password' => Hash::make($validated['password']),
            'photo' => $photoName,
            'mode_notification' => 'message',
            'statut' => 'actif',
            'role' => 'utilisateur',
        ]);

        // Rediriger vers la connexion avec message de succès
        return redirect()->route('login')->with('success', 'Votre compte a bien été créé ! Connectez-vous pour continuer.');
    }
}
