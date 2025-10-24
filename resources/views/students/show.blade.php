@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Detalle de Estudiante</h1>

<div class="card p-3">
  <div><strong>Nombre:</strong> {{ $student->name }}</div>
  <div><strong>Código personal:</strong> {{ $student->codigo_personal }}</div>
  <div><strong>Grado:</strong>
    @if($student->grade)
      {{ $student->grade->nombre }}
      {{ $student->grade->seccion ? ' - Sección '.$student->grade->seccion : '' }}
      {{ $student->grade->nivel ? ' ('.$student->grade->nivel.')' : '' }}
    @else
      <span class="text-gray-400">—</span>
    @endif
  </div>

  <div class="mt-3">
    <a href="{{ route('students.edit',$student) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Volver</a>
  </div>
</div>
@endsection
