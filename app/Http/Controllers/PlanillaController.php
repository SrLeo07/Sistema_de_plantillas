<?php
namespace App\Http\Controllers;

use App\Models\Planilla;
use App\Models\DetallePlanilla;
use App\Models\Empleado;
use Illuminate\Http\Request;

class PlanillaController extends Controller
{
    public function index()
    {
        $planillas = Planilla::with('detalles')->get();
        return view('planillas.index', compact('planillas'));
    }

    public function create()
    {
        return view('planillas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'periodo' => 'required|string|max:50',
        ]);

        $planilla = new Planilla();
        $planilla->id_planilla = \DB::connection('oracle')->selectOne('SELECT seq_planillas.NEXTVAL as id FROM dual')->id;
        $planilla->periodo = $request->periodo;
        $planilla->fecha_generacion = now();
        $planilla->estado = 'generada';
        $planilla->save();

        // Generate details for all active employees
        $empleados = Empleado::where('estado', 'activo')->get();
        foreach ($empleados as $empleado) {
            $detalle = new DetallePlanilla();
            $detalle->id_detalle = \DB::connection('oracle')->selectOne('SELECT seq_detalles_planilla.NEXTVAL as id FROM dual')->id;
            $detalle->id_planilla = $planilla->id_planilla;
            $detalle->id_empleado = $empleado->id_empleado;
            $detalle->salario_base = $empleado->puesto->salario_base ?? 0;
            $detalle->bonificaciones = 0;
            $detalle->deducciones = 0;
            $detalle->salario_neto = $detalle->salario_base + $detalle->bonificaciones - $detalle->deducciones;
            $detalle->save();
        }

        return redirect()->route('planillas.index')->with('success', 'Planilla creada correctamente');
    }

    public function show($id)
    {
        $planilla = Planilla::with('detalles.empleado.puesto')->findOrFail($id);
        return view('planillas.show', compact('planilla'));
    }

    public function edit($id)
    {
        $planilla = Planilla::findOrFail($id);
        return view('planillas.edit', compact('planilla'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'periodo' => 'required|string|max:50',
            'estado' => 'required|string',
        ]);

        $planilla = Planilla::findOrFail($id);
        $planilla->periodo = $request->periodo;
        $planilla->estado = $request->estado;
        $planilla->save();

        return redirect()->route('planillas.index')->with('success', 'Planilla actualizada correctamente');
    }

    public function destroy($id)
    {
        $planilla = Planilla::findOrFail($id);
        $planilla->delete();

        return redirect()->route('planillas.index')->with('success', 'Planilla eliminada correctamente');
    }
}