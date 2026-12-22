<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Consultation générale', 30, 150], ['Pédiatrie', 30, 200], ['Cardiologie', 45, 300]] as [$nom, $duree, $prix]) {
            Service::firstOrCreate(['nom' => $nom], compact('duree', 'prix'));
        }
    }
}
