@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Reporte por alumno</h3>
  <p><strong>{{ $student->name }}</strong> — Código: {{ $student->codigo_personal }}</p>

  <form method="GET" action="{{ route('reports.student.pdf', $student) }}">
    <div class="row g-2">
      <div class="col-auto">
        <label class="form-label">Desde</label>
        <input type="date" name="desde" class="form-control" required>
      </div>
      <div class="col-auto">
        <label class="form-label">Hasta</label>
        <input type="date" name="hasta" class="form-control" required>
      </div>
      <div class="col-auto align-self-end">
        <button class="btn btn-primary">Generar PDF</button>
      </div>
      <div class="col-12 mt-2">
        <a href="{{ route('students.index') }}" class="btn btn-link">Volver</a>
      </div>
    </div>
  </form>
</div>
@endsection
