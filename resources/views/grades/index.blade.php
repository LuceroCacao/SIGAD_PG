@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">Grados y Secciones</h1>

{{-- Filtros --}}
<div class="bg-white border rounded-lg p-4 shadow-sm mb-4">
  <form method="GET" class="grid gap-3 md:grid-cols-12 items-end">
    <div class="md:col-span-4">
      <label class="block text-sm font-medium mb-1">Buscar</label>
      <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Nombre, nivel o sección">
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium mb-1">Nivel</label>
      <input name="nivel" value="{{ request('nivel') }}" class="form-control" placeholder="Básico / Diversificado">
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium mb-1">Turno</label>
      <input name="turno" value="{{ request('turno') }}" class="form-control" placeholder="Matutino / Vespertino">
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium mb-1">Año</label>
      <input type="number" name="anio" value="{{ request('anio') }}" class="form-control">
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-medium mb-1">Orden</label>
      <div class="flex gap-2">
        <select name="sort" class="form-control">
          <option value="created_at" @selected(request('sort','created_at')=='created_at')>Fecha</option>
          <option value="nombre" @selected(request('sort')=='nombre')>Nombre</option>
          <option value="anio" @selected(request('sort')=='anio')>Año</option>
          <option value="seccion" @selected(request('sort')=='seccion')>Sección</option>
          <option value="turno" @selected(request('sort')=='turno')>Turno</option>
          <option value="nivel" @selected(request('sort')=='nivel')>Nivel</option>
        </select>
        <select name="dir" class="form-control w-24">
          <option value="asc"  @selected(request('dir')=='asc')>Asc</option>
          <option value="desc" @selected(request('dir','desc')=='desc')>Desc</option>
        </select>
      </div>
    </div>

    <div class="md:col-span-12 flex flex-wrap gap-2 justify-end">
      <button class="btn btn-primary">Filtrar</button>
      <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary">Limpiar</a>
      <a href="{{ route('grades.create') }}" class="btn btn-success">Nuevo</a>
    </div>
  </form>
</div>

{{-- Tabla --}}
<div class="bg-white border rounded-lg shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full border-collapse">
      <thead class="bg-gray-50">
        <tr class="text-left text-sm text-gray-600">
          <th class="px-4 py-3 font-semibold">#</th>
          <th class="px-4 py-3 font-semibold">Nombre</th>
          <th class="px-4 py-3 font-semibold">Nivel</th>
          <th class="px-4 py-3 font-semibold">Sección</th>
          <th class="px-4 py-3 font-semibold">Turno</th>
          <th class="px-4 py-3 font-semibold">Año</th>
          <th class="px-4 py-3 font-semibold text-right">Acciones</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        @forelse($grades as $g)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-gray-500">{{ $g->id }}</td>
            <td class="px-4 py-3">{{ $g->nombre }}</td>
            <td class="px-4 py-3">{{ $g->nivel ?? '—' }}</td>
            <td class="px-4 py-3">{{ $g->seccion ?? '—' }}</td>
            <td class="px-4 py-3">{{ $g->turno ?? '—' }}</td>
            <td class="px-4 py-3">{{ $g->anio ?? '—' }}</td>
            <td class="px-4 py-3 text-right">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('grades.show', $g) }}">Ver</a>
              <a class="btn btn-sm btn-warning" href="{{ route('grades.edit', $g) }}">Editar</a>
              <form action="{{ route('grades.destroy', $g) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar grado?');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Sin resultados</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-4 py-3 border-t bg-gray-50">
    {{ $grades->links() }}
  </div>
</div>
@endsection
