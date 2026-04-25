<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seance;
use App\Models\Groupe;
use App\Models\Formateur;
use App\Models\Salle;

class SeanceSeeder extends Seeder
{
    public function run(): void
    {
        $groupe = Groupe::where('code', 'DEVOWFS202')->first();
        $mouna = Formateur::where('nom', 'GUELSA')->where('prenom', 'MOUNA')->first();
        $imane = Formateur::where('nom', 'FRITET')->where('prenom', 'IMANE')->first();
        $salle = Salle::where('code', 'SM03')->first();

        if ($groupe && $salle && $mouna && $imane) {
            $seances = [
                // Lundi
                ['jour' => 'Lundi', 'creneau' => 1, 'formateur_id' => $mouna->id],
                ['jour' => 'Lundi', 'creneau' => 2, 'formateur_id' => $mouna->id],
                
                // Mardi
                ['jour' => 'Mardi', 'creneau' => 3, 'formateur_id' => $imane->id],
                ['jour' => 'Mardi', 'creneau' => 4, 'formateur_id' => $imane->id],
                
                // Mercredi
                ['jour' => 'Mercredi', 'creneau' => 1, 'formateur_id' => $imane->id],
                ['jour' => 'Mercredi', 'creneau' => 2, 'formateur_id' => $imane->id],
                
                // Jeudi
                ['jour' => 'Jeudi', 'creneau' => 1, 'formateur_id' => $imane->id],
                ['jour' => 'Jeudi', 'creneau' => 2, 'formateur_id' => $imane->id],
                
                // Vendredi
                ['jour' => 'Vendredi', 'creneau' => 3, 'formateur_id' => $mouna->id],
                ['jour' => 'Vendredi', 'creneau' => 4, 'formateur_id' => $mouna->id],
                
                // Samedi
                ['jour' => 'Samedi', 'creneau' => 1, 'formateur_id' => $mouna->id],
                ['jour' => 'Samedi', 'creneau' => 2, 'formateur_id' => $mouna->id],
            ];

            foreach ($seances as $s) {
                Seance::create([
                    'groupe_id' => $groupe->id,
                    'formateur_id' => $s['formateur_id'],
                    'salle_id' => $salle->id,
                    'jour' => $s['jour'],
                    'creneau' => $s['creneau'],
                ]);
            }
        }
    }
}
