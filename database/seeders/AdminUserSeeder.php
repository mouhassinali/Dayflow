<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() > 0) {
            return;
        }

        DB::table('users')->insert([
            'id' => 1,
            'nom' => 'Mouhassin ALI',
            'sexe' => 'homme',
            'age' => '20',
            'photo' => 'Capture d’écran du 2025-07-02 15-59-01.png',
            'email' => 'mouhassinali8@gmail.com',
            'telephone' => '',
            'mode_notification' => 'message',
            'statut' => 'actif',
            'role' => 'utilisateur',
            'date_inscription' => now()->setTimezone('Africa/Porto-Novo')->setDate(2026, 10, 27)->setTime(9, 0, 0),
            'password' => '$2y$10$V6rJ8ndCFr3sNWqteiGE/uAsZdBMSBBm7lUoEHXLKS3UdqXYAq8PC',
        ]);

        DB::table('users')->insert([
            'id' => 2,
            'nom' => 'Administrateur',
            'sexe' => 'homme',
            'age' => '30',
            'photo' => '',
            'email' => 'admin@gmail.com',
            'telephone' => '',
            'mode_notification' => 'email',
            'statut' => 'actif',
            'role' => 'admin',
            'date_inscription' => now()->setTimezone('Africa/Porto-Novo')->setDate(2026, 11, 21)->setTime(9, 0, 0),
            'password' => Hash::make('admin@password2026'),
        ]);

        DB::table('users')->insert([
            'id' => 3,
            'nom' => 'Ghost',
            'sexe' => 'homme',
            'age' => '20',
            'photo' => 'Capture d’écran du 2025-11-26 22-37-43.png',
            'email' => 'ghost@gmail.com',
            'telephone' => '',
            'mode_notification' => 'message',
            'statut' => 'actif',
            'role' => 'utilisateur',
            'date_inscription' => now()->setTimezone('Africa/Porto-Novo')->setDate(2026, 10, 27)->setTime(9, 0, 0),
            'password' => '$2y$10$JcbHcpH4Uvt3axj9vKegJ.6Ol25dPFHBnRilsaoVR/sNJR5wKK9fW',
        ]);

        DB::table('taches')->insert([
            'id' => 8,
            'user_id' => 1,
            'nom' => 'Sortir',
            'description' => 'Sortir pour aller chez Kéni',
            'date' => '2026-10-31',
            'heure' => '17:00:00',
            'statut' => 'terminee',
        ]);
    }
}
