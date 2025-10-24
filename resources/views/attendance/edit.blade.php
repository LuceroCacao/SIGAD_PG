@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Asistencia — {{ $course->codigo }} · {{ $course->nombre }}</h3>
  @include('partials.flash')

  <form method="GET" class="mb-3">
    <div class="row g-2">
      <div class="col-auto">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" value="{{ $fecha }}" class="form-control" onchange="this.form.submit()">
      </div>
    </div>
  </form>

  <form action="{{ route('attendance.update',$course) }}" method="POST">
    @csrf @method('PUT')
    <input type="hidden" name="fecha" value="{{ $fecha }}">
    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <thead><tr><th>Alumno</th><th>Estado</th><th>Observación</th></tr></thead>
        <tbody>
          @foreach($students as $s)
            @php $reg = $existentes[$s->id] ?? null; @endphp
            <tr>
              <td>{{ $s->name }} <small class="text-muted">({{ $s->codigo_personal }})</small></td>
              <td>
                <select name="estado[{{ $s->id }}]" class="form-select form-select-sm">
                  @foreach(['presente'=>'Presente','ausente'=>'Ausente','justificado'=>'Justificado'] as $k=>$label)
                    <option value="{{ $k }}" @selected(optional($reg)->estado===$k)>{{ $label }}</option>
                  @endforeach
                </select>
              </td>
              <td><input name="obs[{{ $s->id }}]" class="form-control form-control-sm" value="{{ optional($reg)->observacion }}"></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <button class="btn btn-primary">Guardar asistencia</button>
    <a class="btn btn-outline-secondary" href="{{ route('attendance.pdf', [$course,'fecha'=>$fecha]) }}" target="_blank">PDF: Ausentes</a>
    <a href="{{ route('courses.index') }}" class="btn btn-link">Volver</a>
  </form>
</div>
@endsection
