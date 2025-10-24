@props(['action','#','method'=>'POST','submit'=>'Guardar','grade'=>null])

<form action="{{ $action }}" method="POST" class="grid gap-4 md:grid-cols-2">
  @csrf
  @if(in_array(strtoupper($method), ['PUT','PATCH','DELETE'])) @method($method) @endif

  <div class="md:col-span-2">
    <label class="block text-sm font-medium mb-1">Nombre del grado</label>
    <input name="nombre" value="{{ old('nombre', $grade->nombre ?? '') }}" class="form-control" placeholder="p.ej. 4to Bachillerato en Computación">
    @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Nivel</label>
    <input name="nivel" value="{{ old('nivel', $grade->nivel ?? '') }}" class="form-control" placeholder="Básico / Diversificado">
    @error('nivel') <small class="text-danger">{{ $message }}</small> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Sección</label>
    <input name="seccion" value="{{ old('seccion', $grade->seccion ?? '') }}" class="form-control" placeholder="A / B">
    @error('seccion') <small class="text-danger">{{ $message }}</small> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Turno</label>
    <input name="turno" value="{{ old('turno', $grade->turno ?? '') }}" class="form-control" placeholder="Matutino / Vespertino">
    @error('turno') <small class="text-danger">{{ $message }}</small> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Año lectivo</label>
    <input type="number" name="anio" value="{{ old('anio', $grade->anio ?? date('Y')) }}" class="form-control">
    @error('anio') <small class="text-danger">{{ $message }}</small> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium mb-1">Capacidad (opcional)</label>
    <input type="number" name="capacidad" value="{{ old('capacidad', $grade->capacidad ?? '') }}" class="form-control">
    @error('capacidad') <small class="text-danger">{{ $message }}</small> @enderror
  </div>

  <div class="md:col-span-2 text-end">
    <a href="{{ route('grades.index') }}" class="btn btn-secondary">Cancelar</a>
    <button class="btn btn-primary">{{ $submit }}</button>
  </div>
</form>
