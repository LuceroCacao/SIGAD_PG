@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Nuevo Estudiante</h1>

@include('students._form', [
  'action' => route('students.store'),
  'method' => 'POST',
  'submit' => 'Guardar',
  'student' => null,
  'grades' => $grades
])
@endsection
