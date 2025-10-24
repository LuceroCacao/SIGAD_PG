@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Cursos</h3>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Nuevo curso</a>
    </div>

    @include('partials.flash')

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Grado</th>
                    <th>Jornada</th>
                    <th>Ciclo</th>
                    <th>Año</th>
                    <th>Docentes</th>
                    <th>Alumnos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $c)
                    <tr>
                        <td>{{ $c->codigo }}</td>
                        <td>{{ $c->nombre }}</td>
                        <td>
                            @if($c->grade)
                                {{ $c->grade->nombre }}
                                @if(!empty($c->grade->seccion)) ({{ $c->grade->seccion }}) @endif
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $c->jornada ?? '—' }}</td>
                        <td>{{ $c->ciclo ?? '—' }}</td>
                        <td>{{ $c->anio ?? '—' }}</td>
                        <td>{{ $c->teachers_count ?? 0 }}</td>
                        <td>{{ $c->students_count ?? 0 }}</td>
                        <td class="text-end">
                            <a href="{{ route('courses.assign-teachers', $c) }}" class="btn btn-sm btn-outline-secondary">Docentes</a>
                            <a href="{{ route('courses.enroll-students', $c) }}" class="btn btn-sm btn-outline-secondary">Alumnos</a>
                            <a href="{{ route('courses.edit', $c) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('courses.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar curso?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Sin cursos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end">
        {{ $courses->links() }}
    </div>
</div>
@endsection
