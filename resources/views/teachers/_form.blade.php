@props([
    'action' => '#',
    'method' => 'POST',
    'teacher' => null,
    'submit' => 'Guardar',
])

<form action="{{ $action }}" method="POST" class="space-y-3">
    @csrf
    @if(in_array(strtoupper($method), ['PUT','PATCH','DELETE']))
        @method($method)
    @endif

    @include('partials.flash')

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name', $teacher->name ?? '') }}">
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Código</label>
        {{-- IMPORTANTE: name="code" (no "codigo") --}}
        <input type="text" name="code" class="form-control"
               value="{{ old('code', $teacher->code ?? '') }}">
        @error('code') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Correo (opcional)</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', $teacher->email ?? '') }}">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('teachers.index') }}" class="btn btn-link">Cancelar</a>
        <button class="btn btn-primary">{{ $submit }}</button>
    </div>
</form>
