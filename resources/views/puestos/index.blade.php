@extends('layouts.app')

@section('content')
<h2>Puestos</h2>
<a href="{{ route('puestos.create') }}" class="btn btn-primary mb-3">Crear Puesto</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Salario Base</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($puestos as $puesto)
        <tr>
            <td>{{ $puesto->id_puesto }}</td>
            <td>{{ $puesto->nombre }}</td>
            <td>{{ $puesto->salario_base }}</td>
            <td>
                <a href="{{ route('puestos.edit', $puesto->id_puesto) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('puestos.destroy', $puesto->id_puesto) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection