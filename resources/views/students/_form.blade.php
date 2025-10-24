@props([
    'action' => '#',
    'method' => 'POST',
    'submit' => 'Guardar',
    'student' => null,
    'grades' => collect(),
])

<form action="{{ $action }}" method="POST" class="space-y-4">
    @csrf
    @if(in_array(strtoupper($method), ['PUT','PATCH','DELETE'])) @method($method) @endif

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="name" type="text" value="{{ old('name', $student->name ?? '') }}" class="form-control">
        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Código personal</label>
        <input name="personal_code" type="text" value="{{ old('personal_code', $student->personal_code ?? '') }}" class="form-control">
        @error('personal_code')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Grado/Sección (opcional)</label>
        <select name="grade_id" class="form-select">
            <option value="">—</option>
            @foreach($grades as $g)
                <option value="{{ $g->id }}" @selected(old('grade_id', $student->grade_id ?? null) == $g->id)>
                    {{ $g->nombre }}{{ $g->seccion ? ' - Sección '.$g->seccion : '' }} ({{ $g->nivel }})
                </option>
            @endforeach
        </select>
        @error('grade_id')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="mt-3">
        <button class="btn btn-primary">{{ $submit }}</button>
        <a href="{{ route('students.index') }}" class="btn btn-link">Cancelar</a>
    </div>
</form>
