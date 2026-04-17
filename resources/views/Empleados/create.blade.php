@extends('layouts.app')

@section('content')
<h2>Nuevo Empleado</h2>
<form action="{{ route('empleados.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">DPI</label>
            <input type="text" name="dpi" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Puesto</label>
            <select name="id_puesto" class="form-select" required>
                <option value="">Seleccione...</option>
                @foreach($puestos as $puesto)
                    <option value="{{ $puesto->id_puesto }}">{{ $puesto->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Fecha de Nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Fecha de Ingreso</label>
            <input type="date" name="fecha_ingreso" class="form-control" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection