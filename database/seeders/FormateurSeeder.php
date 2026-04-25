<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Formateur;
use App\Models\User;

class FormateurSeeder extends Seeder
{
    public function run(): void
    {
        $formateursInfo = [
            ['matricule' => 'F001', 'nom' => 'FRITET', 'prenom' => 'IMANE', 'email' => 'imane.fritet@ofppt.ma', 'telephone' => '0600000001', 'specialite' => 'Développement Web'],
            ['matricule' => 'F002', 'nom' => 'GUELSA', 'prenom' => 'MOUNA', 'email' => 'mouna.guelsa@ofppt.ma', 'telephone' => '0600000002', 'specialite' => 'Bases de données'],
        ];

        foreach ($formateursInfo as $info) {
            $f = Formateur::create($info);
            // Create a user for each formateur
            User::create([
                'name' => $f->nom . ' ' . $f->prenom,
                'email' => $f->email,
                'password' => bcrypt('password'),
                'role' => 'formateur',
                'formateur_id' => $f->id
            ]);
        }
    }
}
