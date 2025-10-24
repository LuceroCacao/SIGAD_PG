@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Editar Grado</h1>
@include('grades._form', [
  'action' => route('grades.update', $grade),
  'method' => 'PUT',
  'submit' => 'Actualizar',
  'grade' => $grade
])
@endsection
