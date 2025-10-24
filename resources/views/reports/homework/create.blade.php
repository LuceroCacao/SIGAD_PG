@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Reporte de Tarea</h3>

    @include('partials.flash')

    <form action="{{ route('reports.homework.store') }}" method="POST" class="mt-3" id="hw-form">
        @csrf

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Grado/Sección</label>
                <select name="grade_id" id="grade_id" class="form-select" required>
                    <option value="">— Selecciona —</option>
                    @foreach($grades as $g)
                        <option value="{{ $g->id }}">
                            {{ $g->nombre }} {{ $g->seccion ? ' - '.$g->seccion : '' }} ({{ $g->nivel }})
                        </option>
                    @endforeach
                </select>
                @error('grade_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Curso</label>
                <select name="course_id" id="course_id" class="form-select" required disabled>
                    <option value="">— Selecciona un grado primero —</option>
                </select>
                @error('course_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Alumno</label>
                <select name="student_id" id="student_id" class="form-select" required disabled>
                    <option value="">— Selecciona un grado primero —</option>
                </select>
                @error('student_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}" required>
                @error('date') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="status" class="form-select" required>
                    <option value="delivered">Entregada</option>
                    <option value="missing">No entregada</option>
                    <option value="late">Entregada tarde</option>
                </select>
                @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nota (opcional)</label>
                <input type="text" name="note" class="form-control" placeholder="Observaciones">
                @error('note') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-3">
            <button class="btn btn-primary">Guardar</button>
        </div>
    </form>
</div>

{{-- JS simple para combos dependientes --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const gradeSel   = document.getElementById('grade_id');
    const courseSel  = document.getElementById('course_id');
    const studentSel = document.getElementById('student_id');

    gradeSel.addEventListener('change', async () => {
        const gradeId = gradeSel.value;
        // reinicia selects
        courseSel.innerHTML  = '<option value="">— Selecciona —</option>';
        studentSel.innerHTML = '<option value="">— Selecciona —</option>';
        courseSel.disabled = true;
        studentSel.disabled = true;

        if (!gradeId) return;

        // Cursos por grado
        const cRes = await fetch(`{{ url('api/grades') }}/${gradeId}/courses`);
        const courses = await cRes.json();
        courses.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = `${c.codigo ?? ''} ${c.nombre}`;
            courseSel.appendChild(opt);
        });
        courseSel.disabled = false;

        // Alumnos por grado
        const sRes = await fetch(`{{ url('api/grades') }}/${gradeId}/students`);
        const students = await sRes.json();
        students.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = `${s.personal_code ?? ''} ${s.name}`;
            studentSel.appendChild(opt);
        });
        studentSel.disabled = false;
    });
});
</script>
@endsection
