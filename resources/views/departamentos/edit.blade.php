@extends('layouts.app')

@section('content')
<h2>Editar Departamento</h2>
<form action="{{ route('departamentos.update', $departamento->id_departamento) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $departamento->nombre }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Descripción</label>
            <input type="text" name="descripcion" class="form-control" value="{{ $departamento->descripcion }}">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('departamentos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection