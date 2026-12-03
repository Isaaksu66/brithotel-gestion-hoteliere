<?php

namespace Database\Seeders;

use App\Models\Administrateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// Cree le premier compte administrateur a partir du fichier .env
// (ADMIN_MAIL et ADMIN_PASSWORD). Commande : php artisan db:seed
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $mail = env('ADMIN_MAIL', 'admin@brithotel.fr');
        $motpasse = env('ADMIN_PASSWORD');

        if (empty($motpasse)) {
            $this->command?->error("Definir ADMIN_PASSWORD dans le fichier .env avant de lancer le seeder.");
            return;
        }

        Administrateur::updateOrCreate(
            ['mail' => $mail],
            ['nom' => 'Administrateur', 'motpasse' => Hash::make($motpasse), 'role' => 'admin', 'actif' => true]
        );

        $this->command?->info("Compte administrateur cree : $mail");
    }
}
