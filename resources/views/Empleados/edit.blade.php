@extends('layouts.app')

@section('content')
<h2>Editar Empleado</h2>
<form action="{{ route('empleados.update', $empleado->id_empleado) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $empleado->nombre }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Apellido</label>
            <input type="text" name="apellido" class="form-control" value="{{ $empleado->apellido }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">DPI</label>
            <input type="text" name="dpi" class="form-control" value="{{ $empleado->dpi }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Puesto</label>
            <select name="id_puesto" class="form-select" required>
                @foreach($puestos as $puesto)
                    <option value="{{ $puesto->id_puesto }}" {{ $empleado->id_puesto == $puesto->id_puesto ? 'selected' : '' }}>
                        {{ $puesto->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Fecha de Nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ \Carbon\Carbon::parse($empleado->fecha_nacimiento)->format('Y-m-d') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Fecha de Ingreso</label>
            <input type="date" name="fecha_ingreso" class="form-control" value="{{ \Carbon\Carbon::parse($empleado->fecha_ingreso)->format('Y-m-d') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select">
                <option value="activo" {{ $empleado->estado == 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="inactivo" {{ $empleado->estado == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection