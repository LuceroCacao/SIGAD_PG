@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Editar Docente</h3>
    @include('teachers._form', [
        'action' => route('teachers.update', $teacher),
        'method' => 'PUT',
        'teacher' => $teacher,
        'submit' => 'Actualizar',
    ])
</div>
@endsection
