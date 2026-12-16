<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'app' => [
                'name' => config('app.name'),
                'logo' => '/assets/logo.png',
            ],
            'user' => $request->user() ? [
                'id' => $request->user()->id,
                'nom' => $request->user()->nom,
                'email' => $request->user()->email,
                'role' => $request->user()->role,
                'statut' => $request->user()->statut,
                'photo' => $request->user()->photo,
                'age' => $request->user()->age,
                'sexe' => $request->user()->sexe,
                'telephone' => $request->user()->telephone,
                'mode_notification' => $request->user()->mode_notification,
                'date_inscription' => $request->user()->date_inscription,
            ] : null,
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
                'info' => $request->session()->get('info'),
            ],
        ];
    }
}
