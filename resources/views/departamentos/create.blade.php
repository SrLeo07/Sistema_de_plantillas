@extends('layouts.app')

@section('content')
<h2>Crear Departamento</h2>
<form action="{{ route('departamentos.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Descripción</label>
            <input type="text" name="descripcion" class="form-control">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Crear</button>
            <a href="{{ route('departamentos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection