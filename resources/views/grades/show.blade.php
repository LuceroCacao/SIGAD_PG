@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Detalle de Grado</h1>
<div class="card p-3">
  <div><strong>Nombre:</strong> {{ $grade->nombre }}</div>
  <div><strong>Nivel:</strong> {{ $grade->nivel ?? '—' }}</div>
  <div><strong>Sección:</strong> {{ $grade->seccion ?? '—' }}</div>
  <div><strong>Turno:</strong> {{ $grade->turno ?? '—' }}</div>
  <div><strong>Año:</strong> {{ $grade->anio ?? '—' }}</div>
  <div><strong>Capacidad:</strong> {{ $grade->capacidad ?? '—' }}</div>

  <div class="mt-3">
    <a href="{{ route('grades.edit',$grade) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('grades.index') }}" class="btn btn-secondary">Volver</a>
  </div>
</div>
@endsection
