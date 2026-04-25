<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            ['niveau' => 1, 'nom' => 'Digital Design', 'option' => null],
            ['niveau' => 2, 'nom' => 'Digital Design', 'option' => 'UI Designer'],
            ['niveau' => 2, 'nom' => 'Digital Design', 'option' => 'UX Designer'],
            ['niveau' => 1, 'nom' => 'Développement Digital', 'option' => null],
            ['niveau' => 2, 'nom' => 'Développement Digital', 'option' => 'Applications Mobiles'],
            ['niveau' => 2, 'nom' => 'Développement Digital', 'option' => 'Web Full Stack'],
            ['niveau' => 1, 'nom' => 'Intelligence Artificielle', 'option' => null],
            ['niveau' => 2, 'nom' => 'Intelligence Artificielle', 'option' => 'Assistant Data Analyst'],
            ['niveau' => 2, 'nom' => 'Intelligence Artificielle', 'option' => 'Développeur Chatbots'],
            ['niveau' => 1, 'nom' => 'Infrastructure Digitale', 'option' => null],
            ['niveau' => 2, 'nom' => 'Infrastructure Digitale', 'option' => 'Cyber sécurité'],
            ['niveau' => 2, 'nom' => 'Infrastructure Digitale', 'option' => 'Systèmes et Réseaux'],
        ];

        foreach ($filieres as $f) {
            \App\Models\Filiere::create($f);
        }
    }
}
