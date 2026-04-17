@extends('layouts.app')

@section('content')
<h2>Editar Puesto</h2>
<form action="{{ route('puestos.update', $puesto->id_puesto) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $puesto->nombre }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Salario Base</label>
            <input type="number" step="0.01" name="salario_base" class="form-control" value="{{ $puesto->salario_base }}" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('puestos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection