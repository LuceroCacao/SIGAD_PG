@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6">
  <h2 class="text-xl font-semibold">Historial de alumno</h2>
  <p class="text-sm text-gray-600">Seleccione primero el grado y luego el estudiante.</p>

  <div class="mt-4 space-y-3">
    <div>
      <label for="grade_id" class="block font-medium">Grado / Sección</label>
      <select id="grade_id" class="border rounded p-2 w-full">
        <option value="">-- Seleccionar --</option>
        @foreach($grades as $g)
          <option value="{{ $g->id }}" @selected((string)$g->id === (string)($initialGradeId ?? ''))>
            {{ $g->nombre }}{{ $g->seccion ? ' - '.$g->seccion : '' }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <label for="student_id" class="block font-medium">Estudiante</label>
      <select id="student_id" class="border rounded p-2 w-full" disabled>
        <option value="">-- Seleccionar --</option>
      </select>
    </div>

    <div class="flex gap-2">
      <button id="btn_view" class="px-4 py-2 rounded bg-blue-600 text-white disabled:opacity-50" disabled>
        Ver historial
      </button>
      <button id="btn_pdf" class="px-4 py-2 rounded bg-gray-700 text-white disabled:opacity-50" disabled>
        PDF
      </button>
      <small id="debug_msg" class="text-xs text-gray-500"></small>
    </div>
  </div>

  <div id="result" class="mt-6"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const base = "{{ url('/') }}";
  const gradeSel   = document.getElementById('grade_id');
  const studentSel = document.getElementById('student_id');
  const btnView    = document.getElementById('btn_view');
  const btnPdf     = document.getElementById('btn_pdf');
  const debugMsg   = document.getElementById('debug_msg');
  const result     = document.getElementById('result');

  function resetSelect(sel, ph){ sel.innerHTML = `<option value="">${ph||'-- Seleccionar --'}</option>`; }

  async function readJson(res){
    const ct = res.headers.get('content-type') || '';
    const t = await res.text();
    if (!ct.includes('application/json')) throw new Error('No JSON');
    return JSON.parse(t);
  }

  async function loadStudents(gradeId){
    resetSelect(studentSel, 'Cargando estudiantes...');
    studentSel.disabled = true;
    btnView.disabled = true; btnPdf.disabled = true;
    result.innerHTML = '';

    if(!gradeId){ resetSelect(studentSel, '-- Seleccionar --'); return; }

    try{
      const r = await fetch(`${base}/ajax/grades/${gradeId}/students`, {
        headers:{'Accept':'application/json'}, credentials:'same-origin'
      });
      const students = r.ok ? await readJson(r) : [];
      resetSelect(studentSel, students.length ? '-- Seleccionar --' : 'Sin estudiantes');

      students.forEach(s=>{
        const o = document.createElement('option'); o.value = s.id; o.textContent = s.nombre;
        studentSel.appendChild(o);
      });

      studentSel.disabled = !students.length;
      btnView.disabled = true; btnPdf.disabled = true;
      debugMsg.textContent = `grado=${gradeId} | estudiantes=${students.length}`;
    }catch(e){
      console.error(e);
      resetSelect(studentSel, 'Error');
      studentSel.disabled = true;
      debugMsg.textContent = 'Error cargando estudiantes';
    }
  }

  async function viewHistory(studentId){
    result.innerHTML = 'Cargando...';
    try{
      const r = await fetch(`${base}/ajax/students/${studentId}/history`, { headers:{'Accept':'application/json'} });
      const data = await readJson(r);

      const rowsA = data.attendance.map(a =>
        `<tr><td>${a.date||''}</td><td>${a.curso||''}</td><td>${a.status||''}</td><td>${a.note||''}</td></tr>`
      ).join('');
      const rowsH = data.homeworks.map(h =>
        `<tr><td>${h.date||''}</td><td>${h.curso||''}</td><td>${h.status||''}</td><td>${h.note||''}</td></tr>`
      ).join('');

      result.innerHTML = `
        <h3 class="font-semibold mb-1">Asistencias</h3>
        <table class="w-full border-collapse mb-4">
          <thead><tr><th class="border p-2">Fecha</th><th class="border p-2">Curso</th><th class="border p-2">Estado</th><th class="border p-2">Nota</th></tr></thead>
          <tbody>${rowsA || '<tr><td class="border p-2" colspan="4">Sin registros.</td></tr>'}</tbody>
        </table>
        <h3 class="font-semibold mb-1">Tareas</h3>
        <table class="w-full border-collapse">
          <thead><tr><th class="border p-2">Fecha</th><th class="border p-2">Curso</th><th class="border p-2">Estado</th><th class="border p-2">Nota</th></tr></thead>
          <tbody>${rowsH || '<tr><td class="border p-2" colspan="4">Sin registros.</td></tr>'}</tbody>
        </table>
      `;
    }catch(e){
      console.error(e);
      result.innerHTML = '<p class="text-red-600">Error cargando historial.</p>';
    }
  }

  gradeSel.addEventListener('change', e => loadStudents(e.target.value));
  studentSel.addEventListener('change', () => {
    btnView.disabled = !studentSel.value;
    btnPdf.disabled  = !studentSel.value;
  });
  btnView.addEventListener('click', () => studentSel.value && viewHistory(studentSel.value));
  btnPdf.addEventListener('click',  () => studentSel.value && window.open(`${base}/reports/history/pdf?student=${studentSel.value}`, '_blank'));

  // Carga inicial si hay grado preseleccionado
  if(gradeSel.value){ loadStudents(gradeSel.value); }
});
</script>
@endsection
