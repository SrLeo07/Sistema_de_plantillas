@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Empleados</h2>
    <a href="{{ route('empleados.create') }}" class="btn btn-primary">+ Nuevo Empleado</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>DPI</th>
            <th>Puesto</th>
            <th>Fecha Ingreso</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($empleados as $empleado)
        <tr>
            <td>{{ $empleado->id_empleado }}</td>
            <td>{{ $empleado->nombre }} {{ $empleado->apellido }}</td>
            <td>{{ $empleado->dpi }}</td>
            <td>{{ $empleado->puesto->nombre ?? 'Sin puesto' }}</td>
            <td>{{ \Carbon\Carbon::parse($empleado->fecha_ingreso)->format('d/m/Y') }}</td>
            <td>
                <span class="badge {{ $empleado->estado == 'activo' ? 'bg-success' : 'bg-danger' }}">
                    {{ $empleado->estado }}
                </span>
            </td>
            <td>
                <a href="{{ route('empleados.edit', $empleado->id_empleado) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('empleados.destroy', $empleado->id_empleado) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Desactivar empleado?')">Desactivar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection