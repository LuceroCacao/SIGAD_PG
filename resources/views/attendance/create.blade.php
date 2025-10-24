@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Nueva tarea — {{ $course->codigo }} · {{ $course->nombre }}</h3>
  @include('partials.flash')
  <form method="POST" action="{{ route('homework.store',$course) }}">
    @csrf
    <div class="mb-2">
      <label class="form-label">Título</label>
      <input name="titulo" class="form-control" required>
    </div>
    <div class="mb-2">
      <label class="form-label">Descripción</label>
      <textarea name="descripcion" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Fecha de entrega</label>
      <input type="date" name="fecha_entrega" class="form-control" required>
    </div>
    <button class="btn btn-primary">Crear y registrar entregas</button>
    <a href="{{ route('courses.index') }}" class="btn btn-link">Volver</a>
  </form>
</div>
@endsection
