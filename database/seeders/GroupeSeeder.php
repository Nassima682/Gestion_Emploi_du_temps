<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Groupe;
use App\Models\Filiere;

class GroupeSeeder extends Seeder
{
    public function run(): void
    {
        // We will query the "Développement Digital Web Full Stack" filiere
        $filiereWeb = Filiere::where('nom', 'Développement Digital')->where('option', 'Web Full Stack')->first();
        
        if ($filiereWeb) {
            Groupe::updateOrCreate(
                ['code' => 'DEVOWFS202'],
                ['filiere_id' => $filiereWeb->id, 'annee' => '2025/2026']
            );

            Groupe::updateOrCreate(
                ['code' => 'DEVOWFS204'],
                ['filiere_id' => $filiereWeb->id, 'annee' => '2025/2026']
            );
        }
    }
}
