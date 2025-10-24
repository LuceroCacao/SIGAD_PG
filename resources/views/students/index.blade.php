@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Estudiantes</h3>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Nuevo estudiante</a>
    </div>

    @include('partials.flash')

    <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data" class="mb-3 p-3 border rounded bg-light">
        @csrf
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div>
                <label class="form-label mb-1">Archivo Excel</label>
                <input type="file" name="file" class="form-control" accept=".xlsx,.xls">
            </div>
            <div class="small text-muted">
                Formatos: .xlsx, .xls. Encabezados: <code>name</code>, <code>personal_code</code> (también se aceptan <code>nombre</code> y <code>codigo_personal</code>).
            </div>
            <div class="ms-auto">
                <a href="{{ route('students.template') }}" class="btn btn-outline-secondary">Descargar plantilla Excel</a>
                <button class="btn btn-success ms-2">Importar</button>
            </div>
        </div>
        @error('file')<div class="text-danger mt-2">{{ $message }}</div>@enderror
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Código</th>
                    <th>Grado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                    <tr>
                        <td>{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
                        <td>{{ $s->name }}</td>
                        <td>{{ $s->personal_code }}</td>
                        <td>{{ optional($s->grade)->nombre ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('students.show', $s) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                            <a href="{{ route('students.edit', $s) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form action="{{ route('students.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar estudiante?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Sin estudiantes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end">
        {{ $students->links() }}
    </div>
</div>
@endsection
