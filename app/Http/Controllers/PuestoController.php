<?php
namespace App\Http\Controllers;

use App\Models\Puesto;
use Illuminate\Http\Request;

class PuestoController extends Controller
{
    public function index()
    {
        $puestos = Puesto::all();
        return view('puestos.index', compact('puestos'));
    }

    public function create()
    {
        return view('puestos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'salario_base' => 'required|numeric|min:0',
        ]);

        $puesto = new Puesto();
        $puesto->id_puesto = \DB::connection('oracle')->selectOne('SELECT seq_puestos.NEXTVAL as id FROM dual')->id;
        $puesto->nombre = $request->nombre;
        $puesto->salario_base = $request->salario_base;
        $puesto->save();

        return redirect()->route('puestos.index')->with('success', 'Puesto creado correctamente');
    }

    public function edit($id)
    {
        $puesto = Puesto::findOrFail($id);
        return view('puestos.edit', compact('puesto'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'salario_base' => 'required|numeric|min:0',
        ]);

        $puesto = Puesto::findOrFail($id);
        $puesto->nombre = $request->nombre;
        $puesto->salario_base = $request->salario_base;
        $puesto->save();

        return redirect()->route('puestos.index')->with('success', 'Puesto actualizado correctamente');
    }

    public function destroy($id)
    {
        $puesto = Puesto::findOrFail($id);
        $puesto->delete();

        return redirect()->route('puestos.index')->with('success', 'Puesto eliminado correctamente');
    }
}