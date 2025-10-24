@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Editar Estudiante</h1>

@include('students._form', [
  'action' => route('students.update', $student),
  'method' => 'PUT',
  'submit' => 'Actualizar',
  'student' => $student,
  'grades' => $grades
])
@endsection
