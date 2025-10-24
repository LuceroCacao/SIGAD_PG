@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Editar curso</h3>
    @include('partials.flash')

    @include('courses._form', [
        'action' => route('courses.update', $course),
        'method' => 'PUT',
        'course' => $course,
        'grades' => $grades,
        'submit' => 'Actualizar'
    ])

    <a href="{{ route('courses.index') }}" class="btn btn-link mt-3">Cancelar</a>
</div>
@endsection
