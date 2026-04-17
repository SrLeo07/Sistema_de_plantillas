<?php
namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Puesto;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index()
    {
        $empleados = Empleado::with('puesto')->get();
        return view('empleados.index', compact('empleados'));
    }

    public function create()
    {
        $puestos = Puesto::all();
        return view('empleados.create', compact('puestos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'          => 'required|string|max:100',
            'apellido'        => 'required|string|max:100',
            'dpi'             => 'required|string|max:20|unique:oracle.empleados,dpi',
            'fecha_nacimiento' => 'required|date',
            'fecha_ingreso'   => 'required|date',
            'id_puesto'       => 'required',
        ]);

        $empleado = new Empleado();
        $empleado->id_empleado      = \DB::connection('oracle')->selectOne('SELECT seq_empleados.NEXTVAL as id FROM dual')->id;
        $empleado->nombre           = $request->nombre;
        $empleado->apellido         = $request->apellido;
        $empleado->dpi              = $request->dpi;
        $empleado->fecha_nacimiento = $request->fecha_nacimiento;
        $empleado->fecha_ingreso    = $request->fecha_ingreso;
        $empleado->id_puesto        = $request->id_puesto;
        $empleado->estado           = 'activo';
        $empleado->save();

        return redirect()->route('empleados.index')->with('success', 'Empleado creado correctamente');
    }

    public function edit($id)
    {
        $empleado = Empleado::findOrFail($id);
        $puestos  = Puesto::all();
        return view('empleados.edit', compact('empleado', 'puestos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'           => 'required|string|max:100',
            'apellido'         => 'required|string|max:100',
            'fecha_nacimiento' => 'required|date',
            'fecha_ingreso'    => 'required|date',
            'id_puesto'        => 'required',
        ]);

        $empleado = Empleado::findOrFail($id);
        $empleado->nombre           = $request->nombre;
        $empleado->apellido         = $request->apellido;
        $empleado->dpi              = $request->dpi;
        $empleado->fecha_nacimiento = $request->fecha_nacimiento;
        $empleado->fecha_ingreso    = $request->fecha_ingreso;
        $empleado->id_puesto        = $request->id_puesto;
        $empleado->estado           = $request->estado;
        $empleado->save();

        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado correctamente');
    }

    public function destroy($id)
    {
        $empleado = Empleado::findOrFail($id);
        $empleado->estado = 'inactivo';
        $empleado->save();

        return redirect()->route('empleados.index')->with('success', 'Empleado desactivado correctamente');
    }
}