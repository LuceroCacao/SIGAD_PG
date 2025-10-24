@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-start mb-2">
    <div>
      <h3 class="mb-1">Entrega de tarea — {{ $course->codigo }} · {{ $course->nombre }}</h3>
      <p class="mb-0">
        <strong>{{ $homework->titulo }}</strong>
        — Entrega: {{ \Illuminate\Support\Carbon::parse($homework->fecha_entrega)->format('Y-m-d') }}
      </p>
    </div>

    <div class="d-flex gap-2">
      {{-- PDF: No entregaron --}}
      <a class="btn btn-sm btn-outline-secondary"
         href="{{ route('homework.pdf.no', [$course, $homework]) }}"
         target="_blank">
         📄 PDF: No entregaron
      </a>
      {{-- Volver a cursos --}}
      <a href="{{ route('courses.index') }}" class="btn btn-sm btn-link">Volver</a>
    </div>
  </div>

  @include('partials.flash')

  <form action="{{ route('homework.update', [$course, $homework]) }}" method="POST" class="mt-2">
    @csrf
    @method('PUT')

    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead>
          <tr>
            <th>Alumno</th>
            <th style="width:220px;">Estado</th>
            <th>Observación</th>
          </tr>
        </thead>
        <tbody>
          @foreach($students as $s)
            @php $p = $estados[$s->id]->pivot ?? null; @endphp
            <tr>
              <td>
                {{ $s->name }}
                <small class="text-muted">({{ $s->codigo_personal }})</small>
              </td>
              <td>
                <select name="estado[{{ $s->id }}]" class="form-select form-select-sm">
                  @foreach(['entregada'=>'Entregada','no_entregada'=>'No entregada','tarde'=>'Tarde'] as $k => $label)
                    <option value="{{ $k }}" @selected(optional($p)->estado === $k)>{{ $label }}</option>
                  @endforeach
                </select>
              </td>
              <td>
                <input name="obs[{{ $s->id }}]" class="form-control form-control-sm"
                       value="{{ optional($p)->observacion }}">
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-2 d-flex gap-2">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-outline-secondary"
         href="{{ route('homework.pdf.no', [$course, $homework]) }}"
         target="_blank">
         📄 PDF: No entregaron
      </a>
      <a href="{{ route('courses.index') }}" class="btn btn-link">Volver</a>
    </div>
  </form>
</div>
@endsection
