@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Prueba de Reportes — Asistencia</h3>
    <p class="text-muted">Use los filtros de <strong>Grado/Sección</strong> para cargar Cursos y Estudiantes.</p>

    <form class="mt-4" method="POST" action="{{ route('reports.attendance.store') }}">
        @csrf

        <div class="row g-3 align-items-end">
            {{-- Grado --}}
            <div class="col-md-6">
                <label class="form-label">Grado/Sección</label>
                <select id="att_gradeSelect" class="form-select" required>
                    <option value="">-- Seleccionar --</option>
                    @foreach($grades as $g)
                        <option value="{{ $g->id }}">
                            {{ $g->nombre }}
                        </option>
                    @endforeach
                </select>
                <div class="form-text">Al elegir grado se cargan Cursos y Estudiantes.</div>
            </div>

            {{-- Curso --}}
            <div class="col-md-6">
                <label class="form-label">Curso</label>
                <select id="att_courseSelect" name="course_id" class="form-select" required>
                    <option value="">-- Seleccionar --</option>
                </select>
            </div>

            {{-- Estudiante --}}
            <div class="col-md-6">
                <label class="form-label">Estudiante</label>
                <select id="att_studentSelect" name="student_id" class="form-select" required>
                    <option value="">-- Seleccionar --</option>
                </select>
            </div>

            {{-- Docente --}}
            <div class="col-md-6">
                <label class="form-label">Docente</label>
                <select name="teacher_id" class="form-select" required>
                    <option value="">-- Seleccionar --</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Fecha --}}
            <div class="col-md-3">
                <label class="form-label">Fecha</label>
                <input type="date" class="form-control" name="date" value="{{ now()->toDateString() }}" required>
            </div>

            {{-- Estado --}}
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="status" class="form-select" required>
                    <option value="present">Presente</option>
                    <option value="absent">Ausente</option>
                    <option value="late">Tarde</option>
                    <option value="excused">Justificado</option>
                </select>
            </div>

            {{-- Nota --}}
            <div class="col-md-6">
                <label class="form-label">Nota (opcional)</label>
                <input type="text" class="form-control" name="note" placeholder="Observación">
            </div>

            <div class="col-12">
                <button class="btn btn-primary">Guardar asistencia</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const gradeSelect   = document.getElementById('att_gradeSelect');
    const courseSelect  = document.getElementById('att_courseSelect');
    const studentSelect = document.getElementById('att_studentSelect');

    gradeSelect.addEventListener('change', async () => {
        const gradeId = gradeSelect.value;

        // Limpia dependientes
        courseSelect.innerHTML  = '<option value="">-- Seleccionar --</option>';
        studentSelect.innerHTML = '<option value="">-- Seleccionar --</option>';

        if (!gradeId) return;

        try {
            // Cursos del grado
            const r1 = await fetch(`/ajax/grades/${gradeId}/courses`);
            const courses = await r1.json();
            courses.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.nombre;
                courseSelect.appendChild(opt);
            });

            // Estudiantes del grado
            const r2 = await fetch(`/ajax/grades/${gradeId}/students`);
            const students = await r2.json();
            students.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.name; // Student->name
                studentSelect.appendChild(opt);
            });
        } catch (e) {
            console.error('Error cargando datos AJAX:', e);
        }
    });
});
</script>
@endpush
