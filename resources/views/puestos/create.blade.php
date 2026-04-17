@extends('layouts.app')

@section('content')
<h2>Crear Puesto</h2>
<form action="{{ route('puestos.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Salario Base</label>
            <input type="number" step="0.01" name="salario_base" class="form-control" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Crear</button>
            <a href="{{ route('puestos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection