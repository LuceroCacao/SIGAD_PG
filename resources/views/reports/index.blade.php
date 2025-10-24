@extends('layouts.app')

@section('content')
<div class="container">

    <h3>Prueba de Reportes</h3>
    <p class="text-muted">Use los filtros de <strong>Grado/Sección</strong> para cargar Cursos y Estudiantes.</p>

    {{-- Mensajes flash --}}
    @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revise los campos:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTRO BASE: GRADO/SECCIÓN --}}
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <label for="grade_id" class="form-label">Grado/Sección</label>
                    <select id="grade_id" class="form-select">
                        <option value="">-- Seleccionar --</option>
                        @foreach($grades as $g)
                            <option value="{{ $g->id }}">
                                {{ $g->nombre }} {{ $g->seccion ? '('.$g->seccion.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <small class="text-muted d-block mt-4">
                        Al elegir grado se cargan <strong>Cursos</strong> y <strong>Estudiantes</strong>.
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== ASISTENCIA ==================== --}}
    <h5 class="mb-2">Asistencia</h5>
    <form id="form-attendance" action="{{ route('reports.attendance.store') }}" method="POST" class="card mb-5">
        @csrf
        <div class="card-body row g-3">
            <input type="hidden" name="grade_id" id="grade_id_att">

            <div class="col-md-6">
                <label class="form-label">Curso</label>
                <select id="course_id" name="course_id" class="form-select">
                    <option value="">-- Seleccionar --</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Estudiante</label>
                <select id="student_id" name="student_id" class="form-select">
                    <option value="">-- Seleccionar --</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Docente</label>
                <select name="teacher_id" class="form-select">
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="status" class="form-select">
                    <option value="present">Presente</option>
                    <option value="absent">Ausente</option>
                    <option value="late">Tarde</option>
                    <option value="excused">Justificado</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Nota (opcional)</label>
                <input type="text" name="note" class="form-control" placeholder="Observación">
            </div>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary">Guardar asistencia</button>
        </div>
    </form>

    {{-- ==================== TAREAS ==================== --}}
    <h5 class="mb-2">Tareas</h5>
    <form id="form-homework" action="{{ route('reports.homework.store') }}" method="POST" class="card">
        @csrf
        <div class="card-body row g-3">

            {{-- Reutilizamos el mismo grado, curso y estudiante --}}
            <input type="hidden" name="grade_id" id="grade_id_hw">

            <div class="col-md-6">
                <label class="form-label">Curso</label>
                <select id="course_id_hw" name="course_id" class="form-select">
                    <option value="">-- Seleccionar --</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Estudiante</label>
                <select id="student_id_hw" name="student_id" class="form-select">
                    <option value="">-- Seleccionar --</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Docente</label>
                <select name="teacher_id" class="form-select">
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="status" class="form-select">
                    <option value="delivered">Entregado</option>
                    <option value="missing">No entregado</option>
                    <option value="late">Entregado tarde</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Nota (opcional)</label>
                <input type="text" name="note" class="form-control" placeholder="Observación">
            </div>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary">Guardar tarea</button>
        </div>
    </form>

</div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const gradeSel   = document.querySelector('#grade_id');
  const courseSel  = document.querySelector('#course_id');
  const studentSel = document.querySelector('#student_id');

  const courseSelHw  = document.querySelector('#course_id_hw');
  const studentSelHw = document.querySelector('#student_id_hw');

  const gradeIdAtt = document.querySelector('#grade_id_att');
  const gradeIdHw  = document.querySelector('#grade_id_hw');

  // helper
  async function fetchJson(url) {
    const r = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
    return r.json();
  }

  function fillSelect(select, rows, valueKey, textKey) {
    select.innerHTML = '<option value="">-- Seleccionar --</option>';
    rows.forEach(row => {
      const opt = document.createElement('option');
      opt.value = row[valueKey];
      opt.textContent = row[textKey];
      select.appendChild(opt);
    });
  }

  gradeSel.addEventListener('change', async () => {
    const id = gradeSel.value;
    if (!id) {
      // limpiar
      fillSelect(courseSel, [], 'id', 'nombre');
      fillSelect(studentSel, [], 'id', 'name');
      fillSelect(courseSelHw, [], 'id', 'nombre');
      fillSelect(studentSelHw, [], 'id', 'name');
      gradeIdAtt.value = '';
      gradeIdHw.value = '';
      return;
    }

    // guardar el grade_id dentro de ambos forms
    gradeIdAtt.value = id;
    gradeIdHw.value  = id;

    // Cargar cursos y estudiantes
    const [courses, students] = await Promise.all([
      fetchJson(`/ajax/grades/${id}/courses`),
      fetchJson(`/ajax/grades/${id}/students`)
    ]);

    // Llenar los 2 selects de cursos y de estudiantes (Asistencia y Tareas)
    fillSelect(courseSel, courses, 'id', 'nombre');
    fillSelect(courseSelHw, courses, 'id', 'nombre');

    fillSelect(studentSel, students, 'id', 'name');
    fillSelect(studentSelHw, students, 'id', 'name');
  });
});
</script>
@endpush
