@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Nuevo Docente</h3>
    @include('teachers._form', [
        'action' => route('teachers.store'),
        'method' => 'POST',
        'teacher' => null,
        'submit' => 'Guardar',
    ])
</div>
@endsection
