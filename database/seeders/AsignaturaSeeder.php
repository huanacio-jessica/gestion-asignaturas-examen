<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturaSeeder extends Seeder
{
    public function run(): void
    {
        Asignatura::create(['nombre' => 'Programación I',  'nivel' => 'Básico']);
        Asignatura::create(['nombre' => 'Bases de Datos',  'nivel' => 'Intermedio']);
        Asignatura::create(['nombre' => 'Arquitectura SW', 'nivel' => 'Avanzado']);
    }
}
