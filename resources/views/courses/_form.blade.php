@php
    $action = $action ?? '';
    $method = strtoupper($method ?? 'POST');
    $submit = $submit ?? 'Guardar';
    $course = $course ?? null;
    $grades = $grades ?? collect();
@endphp

<form action="{{ $action }}" method="POST" class="space-y-4">
    @csrf
    @if(in_array($method, ['PUT','PATCH','DELETE']))
        @method($method)
    @endif

    <div class="mb-3">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" class="form-control"
               value="{{ old('codigo', $course->codigo ?? '') }}">
        @error('codigo') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control"
               value="{{ old('nombre', $course->nombre ?? '') }}">
        @error('nombre') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Grado/Sección</label>
        <select name="grade_id" class="form-select">
            @foreach($grades as $g)
                <option value="{{ $g->id }}"
                    @selected(old('grade_id', $course->grade_id ?? null) == $g->id)>
                    {{ $g->nombre_completo ?? ($g->nombre.' '.$g->seccion.' ('.$g->nivel.')') }}
                </option>
            @endforeach
        </select>
        @error('grade_id') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Jornada</label>
            <input type="text" name="jornada" class="form-control"
                   value="{{ old('jornada', $course->jornada ?? '') }}">
            @error('jornada') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Ciclo</label>
            <input type="text" name="ciclo" class="form-control"
                   value="{{ old('ciclo', $course->ciclo ?? '') }}">
            @error('ciclo') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Año</label>
            <input type="number" name="anio" class="form-control"
                   value="{{ old('anio', $course->anio ?? date('Y')) }}">
            @error('anio') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
    </div>

    <button class="btn btn-primary mt-3">{{ $submit }}</button>
</form>
