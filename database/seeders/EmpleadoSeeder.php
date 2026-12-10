<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empleado;
use App\Models\Cargo;
use App\Models\Nivel;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    for ($i = 1; $i <= 12; $i++) {
    Empleado::create([
        'nombre' => 'Empleado ' . $i,
        'primer_apellido' => 'Garcia',
        'segundo_apellido' => 'Lopez',
        'email' => 'hora8-' . $i . '@example.com',
        'IDcargo' => Cargo::inRandomOrder()->firstOrFail()->IDcargo,
        'IDnivel' => Nivel::inRandomOrder()->firstOrFail()->IDnivel,
        'fecha_contratacion' => '2024-01-15'
    ]);
}
    }
}
