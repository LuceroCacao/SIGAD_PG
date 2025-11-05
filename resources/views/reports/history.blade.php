@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <h1 class="text-2xl font-semibold mb-6">Historial de reportes</h1>

    {{-- Filtro por grado --}}
    <form method="GET" action="{{ url('/reports/history') }}" class="mb-6">
        <div class="grid grid-cols-3 gap-4 items-end">
            <div>
                <label for="grade_id" class="block font-medium">Grado / Sección</label>
                <select id="grade_id" name="grade_id" class="form-select w-full">
                    <option value="">-- Seleccionar --</option>
                    @foreach($grades as $g)
                        <option value="{{ $g->id }}"
                            {{ (string)$g->id === (string)($initialGradeId ?? '') ? 'selected' : '' }}>
                            {{ $g->nombre }}{{ $g->seccion ? ' - '.$g->seccion : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="overflow-x-auto">
        <table class="table-auto w-full border rounded">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 text-left">#</th>
                    <th class="p-2 text-left">Estudiante</th>
                    <th class="p-2 text-left">Código</th>
                    <th class="p-2 text-left">Grado</th>
                    <th class="p-2 text-left">Descripción</th>
                    <th class="p-2 text-left">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $i => $r)
                    <tr class="border-t">
                        <td class="p-2">{{ $rows->firstItem() + $i }}</td>
                        <td class="p-2">{{ $r->estudiante }}</td>
                        <td class="p-2">{{ $r->codigo }}</td>
                        <td class="p-2">{{ $r->grado }}</td>
                        <td class="p-2">{{ $r->descripcion }}</td>
                        <td class="p-2">{{ \Carbon\Carbon::parse($r->fecha)->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">Sin registros</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación --}}
    <div class="mt-4">
        {{ $rows->links() }}
    </div>
</div>
@endsection
