<?php

namespace Database\Seeders;

use App\Models\Departamento;
use Illuminate\Database\Seeder;

class DepartamentoSeeder extends Seeder
{
    public function run(): void
    {
        $departamentos = [
            ['nombre' => 'Recursos Humanos', 'descripcion' => 'Gestión de personal'],
            ['nombre' => 'Tecnología', 'descripcion' => 'Desarrollo y soporte IT'],
            ['nombre' => 'Finanzas', 'descripcion' => 'Gestión financiera'],
            ['nombre' => 'Ventas', 'descripcion' => 'Equipo de ventas'],
        ];

        foreach ($departamentos as $dep) {
            $departamento = new Departamento();
            $departamento->id_departamento = \DB::connection('oracle')->selectOne('SELECT seq_departamentos.NEXTVAL as id FROM dual')->id;
            $departamento->nombre = $dep['nombre'];
            $departamento->descripcion = $dep['descripcion'];
            $departamento->save();
        }
    }
}