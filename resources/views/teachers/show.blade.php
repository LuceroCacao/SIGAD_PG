@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Detalle de Docente</h1>
<div class="card p-3">
  <div><strong>Nombre:</strong> {{ $teacher->name }}</div>
  <div><strong>Código:</strong> {{ $teacher->codigo }}</div>
  <div><strong>Correo:</strong> {{ $teacher->email ?? '—' }}</div>

  <div class="mt-3">
    <a href="{{ route('teachers.edit',$teacher) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Volver</a>
  </div>
</div>
@endsection
