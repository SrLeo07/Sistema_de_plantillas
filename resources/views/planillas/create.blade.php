@extends('layouts.app')

@section('content')
<h2>Crear Planilla</h2>
<form action="{{ route('planillas.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Período</label>
            <input type="text" name="periodo" class="form-control" placeholder="Ej: Enero 2024" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Crear y Generar</button>
            <a href="{{ route('planillas.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection