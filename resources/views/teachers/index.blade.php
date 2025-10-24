@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Docentes</h3>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">Nuevo docente</a>
    </div>

    @include('partials.flash')

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Código</th>
                    <th>Correo</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $t)
                    <tr>
                        <td>{{ $t->name }}</td>
                        <td>{{ $t->code }}</td>
                        <td>{{ $t->email ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('teachers.edit', $t) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('teachers.destroy', $t) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar docente?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Sin docentes.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end">
        {{ $teachers->links() }}
    </div>
</div>
@endsection
