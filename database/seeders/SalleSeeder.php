<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Salle;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        // 6 salles de cours (SC)
        for ($i = 1; $i <= 6; $i++) {
            Salle::create([
                'code' => 'SC' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'type' => 'SC',
                'capacite' => 30
            ]);
        }
        
        // 10 salles multimédia (SM)
        for ($i = 1; $i <= 10; $i++) {
            Salle::create([
                'code' => 'SM' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'type' => 'SM',
                'capacite' => 25
            ]);
        }
    }
}
