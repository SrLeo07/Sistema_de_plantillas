@extends('layouts.app')

@section('content')
<h2>Departamentos</h2>
<a href="{{ route('departamentos.create') }}" class="btn btn-primary mb-3">Crear Departamento</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($departamentos as $departamento)
        <tr>
            <td>{{ $departamento->id_departamento }}</td>
            <td>{{ $departamento->nombre }}</td>
            <td>{{ $departamento->descripcion }}</td>
            <td>
                <a href="{{ route('departamentos.edit', $departamento->id_departamento) }}" class="btn btn-sm btn-warning">Editar</a>
                <form action="{{ route('departamentos.destroy', $departamento->id_departamento) }}" method="POST" style="display:inline;">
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