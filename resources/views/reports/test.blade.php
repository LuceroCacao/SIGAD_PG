@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6">
  <h2 class="text-xl font-semibold">Prueba de Reportes</h2>
  <p class="text-sm text-gray-600">Use el grado para cargar Cursos y Estudiantes.</p>

  {{-- Mensajes flash/errores seguros --}}
  @if(session('success'))
    <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-sm">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="mb-4 p-3 rounded bg-yellow-50 border border-yellow-200 text-sm">
      <strong>Revise los campos:</strong>
      <ul class="list-disc ml-5">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  {{-- Grado --}}
  <label for="grade_id" class="block font-medium mt-2">Grado/Sección</label>
  <select id="grade_id" class="border rounded p-2 w-full">
    <option value="">-- Seleccionar grado --</option>
    @foreach($grades as $g)
      <option value="{{ $g->id }}" {{ (string)($initialGradeId ?? '') === (string)$g->id ? 'selected' : '' }}>
        {{ $g->nombre }}{{ $g->seccion ? ' - '.$g->seccion : '' }}
      </option>
    @endforeach
  </select>
  <small id="debug_msg" class="text-xs text-gray-500"></small>

  {{-- Form Asistencia --}}
  <form id="form_attendance" action="{{ route('reports.attendance.store') }}" method="POST" class="mt-6 space-y-3">
    @csrf
    <div>
      <label for="course_id" class="block font-medium">Curso</label>
      <select id="course_id" name="course_id" class="border rounded p-2 w-full" required>
        <option value="">-- Seleccionar --</option>
      </select>
      <small id="course_hint" class="text-xs text-gray-500"></small>
    </div>

    <div>
      <label for="student_id" class="block font-medium">Estudiante</label>
      <select id="student_id" name="student_id" class="border rounded p-2 w-full" required>
        <option value="">-- Seleccionar --</option>
      </select>
      <small id="student_hint" class="text-xs text-gray-500"></small>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
      <div>
        <label for="date_att" class="block font-medium">Fecha</label>
        <input id="date_att" name="date" type="date" class="border rounded p-2 w-full"
               value="{{ now()->format('Y-m-d') }}" required>
      </div>
      <div>
        <label for="status_att" class="block font-medium">Estado</label>
        <select id="status_att" name="status" class="border rounded p-2 w-full">
          <option value="Presente">Presente</option>
          <option value="Ausente">Ausente</option>
          <option value="Retardo">Retardo</option>
        </select>
      </div>
      <div>
        <label for="note_att" class="block font-medium">Nota (opcional)</label>
        <input id="note_att" name="note" class="border rounded p-2 w-full" placeholder="Observación">
      </div>
    </div>

    <div class="flex gap-2 mt-2">
      <button id="btn_save_att" type="submit" class="px-4 py-2 rounded bg-blue-600 text-white">Guardar asistencia</button>
      <button id="btn_pdf" type="button" class="px-4 py-2 rounded bg-gray-700 text-white">Generar PDF</button>
    </div>
  </form>
</div>

{{-- JS ultra simple y seguro --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
  const base = "{{ url('/') }}";
  const gradeSel = document.getElementById('grade_id');
  const courseSel = document.getElementById('course_id');
  const studentSel = document.getElementById('student_id');
  const courseHint = document.getElementById('course_hint');
  const studentHint = document.getElementById('student_hint');
  const debugMsg = document.getElementById('debug_msg');
  const btnPdf = document.getElementById('btn_pdf');

  function resetSelect(sel, ph) {
    sel.innerHTML = '';
    const o = document.createElement('option');
    o.value = ''; o.textContent = ph || '-- Seleccionar --';
    sel.appendChild(o);
  }

  async function j(res) {
    const ct = res.headers.get('content-type') || '';
    const t = await res.text();
    if (!ct.includes('application/json')) throw new Error('No JSON');
    return JSON.parse(t);
  }

  async function loadByGrade(gid) {
    resetSelect(courseSel, 'Cargando cursos...');
    resetSelect(studentSel, 'Cargando estudiantes...');
    if (!gid) { resetSelect(courseSel); resetSelect(studentSel); return; }

    try {
      const [rc, rs] = await Promise.all([
        fetch(`${base}/ajax/grades/${gid}/courses`, { headers:{'Accept':'application/json'}}),
        fetch(`${base}/ajax/grades/${gid}/students`, { headers:{'Accept':'application/json'}}),
      ]);
      const courses = await j(rc);
      const students = await j(rs);

      resetSelect(courseSel, courses.length ? '-- Seleccionar --' : 'Sin cursos');
      courses.forEach(c => {
        const o = document.createElement('option'); o.value = c.id; o.textContent = c.nombre; courseSel.appendChild(o);
      });
      courseHint.textContent = `(${courses.length}) curso(s).`;

      resetSelect(studentSel, students.length ? '-- Seleccionar --' : 'Sin estudiantes');
      students.forEach(s => {
        const o = document.createElement('option'); o.value = s.id; o.textContent = s.nombre; studentSel.appendChild(o);
      });
      studentHint.textContent = `(${students.length}) estudiante(s).`;

      debugMsg.textContent = `grado=${gid} | cursos=${courses.length}, estudiantes=${students.length}`;
    } catch (e) {
      console.error(e);
      debugMsg.textContent = 'Error cargando dependencias';
      resetSelect(courseSel, 'Error');
      resetSelect(studentSel, 'Error');
    }
  }

  // PDF
  btnPdf.addEventListener('click', () => {
    const sid = studentSel.value;
    if (!sid) return alert('Seleccione un estudiante.');
    window.open(`${base}/reports/history/pdf?student=${sid}`, '_blank');
  });

  gradeSel.addEventListener('change', e => loadByGrade(e.target.value));

  // Carga inicial si hay uno seleccionado
  if (gradeSel.value) loadByGrade(gradeSel.value);
});
</script>
@endsection
