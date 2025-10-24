@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-6">
  <h3 class="text-xl font-semibold mb-4">Nuevo curso</h3>

  @if ($errors->any())
    <div class="mb-4 p-3 rounded bg-yellow-50 border border-yellow-200 text-sm">
      <strong>Revise los campos:</strong>
      <ul class="list-disc ml-5">
        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('courses.store') }}" method="POST" class="space-y-3">
    @csrf

    <div>
      <label for="nombre" class="block font-medium">Nombre del curso</label>
      <input type="text" id="nombre" name="nombre" class="border rounded p-2 w-full"
             value="{{ old('nombre') }}" required>
    </div>

    <div>
      <label for="grade_id" class="block font-medium">Grado/Sección</label>
      <select id="grade_id" name="grade_id" class="border rounded p-2 w-full" required>
        <option value="">-- Seleccionar grado --</option>
        @foreach($grades as $g)
          <option value="{{ $g->id }}" @selected(old('grade_id')==$g->id)>
            {{ $g->nombre }}{{ $g->seccion ? ' - '.$g->seccion : '' }}
          </option>
        @endforeach
      </select>
    </div>

    <button class="px-4 py-2 rounded bg-blue-600 text-white">Guardar</button>
  </form>
</div>
@endsection
