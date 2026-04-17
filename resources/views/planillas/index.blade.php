@extends('layouts.app')

@section('content')
<h2>Planillas</h2>
<a href="{{ route('planillas.create') }}" class="btn btn-primary mb-3">Crear Planilla</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Período</th>
            <th>Fecha Generación</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($planillas as $planilla)
        <tr>
            <td>{{ $planilla->id_planilla }}</td>
            <td>{{ $planilla->periodo }}</td>
            <td>{{ $planilla->fecha_generacion }}</td>
            <td>{{ $planilla->estado }}</td>
            <td>
                <a href="{{ route('planillas.show', $planilla->id_planilla) }}" class="btn btn-sm btn-info">Ver</a>
                <a href="{{ route('planillas.edit', $planilla->id_planilla) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('planillas.destroy', $planilla->id_planilla) }}" method="POST" style="display:inline;">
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