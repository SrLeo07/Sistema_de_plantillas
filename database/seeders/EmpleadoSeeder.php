<?php

namespace Database\Seeders;

use App\Models\Empleado;
use Illuminate\Database\Seeder;

class EmpleadoSeeder extends Seeder
{
    public function run(): void
    {
        $empleados = [
            [
                'nombre' => 'Juan',
                'apellido' => 'Pérez',
                'dpi' => '1234567890123',
                'fecha_nacimiento' => '1985-05-15',
                'fecha_ingreso' => '2020-01-10',
                'id_puesto' => 1,
                'estado' => 'activo'
            ],
            [
                'nombre' => 'María',
                'apellido' => 'García',
                'dpi' => '9876543210987',
                'fecha_nacimiento' => '1990-08-22',
                'fecha_ingreso' => '2021-03-15',
                'id_puesto' => 2,
                'estado' => 'activo'
            ],
            [
                'nombre' => 'Carlos',
                'apellido' => 'López',
                'dpi' => '4567890123456',
                'fecha_nacimiento' => '1988-12-03',
                'fecha_ingreso' => '2019-07-20',
                'id_puesto' => 3,
                'estado' => 'activo'
            ],
            [
                'nombre' => 'Ana',
                'apellido' => 'Martínez',
                'dpi' => '7890123456789',
                'fecha_nacimiento' => '1992-04-18',
                'fecha_ingreso' => '2022-09-05',
                'id_puesto' => 4,
                'estado' => 'activo'
            ],
        ];

        foreach ($empleados as $emp) {
            $empleado = new Empleado();
            $empleado->id_empleado = \DB::connection('oracle')->selectOne('SELECT seq_empleados.NEXTVAL as id FROM dual')->id;
            $empleado->nombre = $emp['nombre'];
            $empleado->apellido = $emp['apellido'];
            $empleado->dpi = $emp['dpi'];
            $empleado->fecha_nacimiento = $emp['fecha_nacimiento'];
            $empleado->fecha_ingreso = $emp['fecha_ingreso'];
            $empleado->id_puesto = $emp['id_puesto'];
            $empleado->estado = $emp['estado'];
            $empleado->save();
        }
    }
}