<?php

namespace Database\Seeders;

use App\Models\Puesto;
use Illuminate\Database\Seeder;

class PuestoSeeder extends Seeder
{
    public function run(): void
    {
        $puestos = [
            ['nombre' => 'Gerente de RRHH', 'salario_base' => 5000.00],
            ['nombre' => 'Desarrollador Senior', 'salario_base' => 4000.00],
            ['nombre' => 'Contador', 'salario_base' => 3500.00],
            ['nombre' => 'Vendedor', 'salario_base' => 2500.00],
            ['nombre' => 'Asistente Administrativo', 'salario_base' => 2000.00],
        ];

        foreach ($puestos as $p) {
            $puesto = new Puesto();
            $puesto->id_puesto = \DB::connection('oracle')->selectOne('SELECT seq_puestos.NEXTVAL as id FROM dual')->id;
            $puesto->nombre = $p['nombre'];
            $puesto->salario_base = $p['salario_base'];
            $puesto->save();
        }
    }
}