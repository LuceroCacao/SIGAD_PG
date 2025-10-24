@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Últimas asistencias</h3>
  <div class="table-responsive mt-3">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Fecha</th><th>Curso</th><th>Estudiante</th><th>Docente</th><th>Estado</th><th>Nota</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $a)
          <tr>
            <td>{{ $a->date?->format('Y-m-d') }}</td>
            <td>{{ $a->course?->codigo }} — {{ $a->course?->nombre }}</td>
            <td>{{ $a->student?->name }}</td>
            <td>{{ $a->teacher?->name }}</td>
            <td>{{ $a->status }}</td>
            <td>{{ $a->note }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted">Sin registros.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
