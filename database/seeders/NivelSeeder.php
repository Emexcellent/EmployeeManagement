<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Nivel;

class NivelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salarios = [
            15000,
            18000,
            21000,
            24000,
            100000,
        ];

        foreach ($salarios as $salario){
            Nivel::firstOrCreate([
                'salario' => $salario,
            ]);
        }
    }
}
