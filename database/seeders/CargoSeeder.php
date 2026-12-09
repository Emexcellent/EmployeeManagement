<?php

namespace Database\Seeders;

use Carbon\Traits\Timestamp;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cargo;

class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $cargos =[
            'Desarrollador',
            'Recursos humanos',
            'Recepcionista',
            'Redes sociales',
            'Gerente',
        ];

        foreach ($cargos as $cargo) {
            Cargo::firstOrCreate([
                'nombre_cargo' => $cargo,
            ]);
        }
    }
}
