@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Nuevo Grado</h1>
@include('grades._form', [
  'action' => route('grades.store'),
  'method' => 'POST',
  'submit' => 'Guardar',
  'grade' => null
])
@endsection
