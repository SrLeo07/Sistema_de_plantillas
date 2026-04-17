@extends('layouts.app')

@section('content')
<h2>Editar Planilla</h2>
<form action="{{ route('planillas.update', $planilla->id_planilla) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Período</label>
            <input type="text" name="periodo" class="form-control" value="{{ $planilla->periodo }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select">
                <option value="generada" {{ $planilla->estado == 'generada' ? 'selected' : '' }}>Generada</option>
                <option value="procesada" {{ $planilla->estado == 'procesada' ? 'selected' : '' }}>Procesada</option>
                <option value="pagada" {{ $planilla->estado == 'pagada' ? 'selected' : '' }}>Pagada</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('planillas.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection