@extends('layouts.app')

@section('content')
<h2>Detalles de Planilla: {{ $planilla->periodo }}</h2>
<a href="{{ route('planillas.index') }}" class="btn btn-secondary mb-3">Volver</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Empleado</th>
            <th>Puesto</th>
            <th>Salario Base</th>
            <th>Bonificaciones</th>
            <th>Deducciones</th>
            <th>Salario Neto</th>
        </tr>
    </thead>
    <tbody>
        @foreach($planilla->detalles as $detalle)
        <tr>
            <td>{{ $detalle->empleado->nombre }} {{ $detalle->empleado->apellido }}</td>
            <td>{{ $detalle->empleado->puesto->nombre }}</td>
            <td>{{ $detalle->salario_base }}</td>
            <td>{{ $detalle->bonificaciones }}</td>
            <td>{{ $detalle->deducciones }}</td>
            <td>{{ $detalle->salario_neto }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection