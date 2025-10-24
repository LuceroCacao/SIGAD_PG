<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial del alumno</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color:#111; }
    h1 { font-size: 18px; margin: 0 0 6px; }
    h2 { font-size: 14px; margin: 18px 0 6px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
    th, td { border: 1px solid #ccc; padding: 6px; }
    th { background: #f3f3f3; text-align: left; }
    .muted { color:#666; }
  </style>
</head>
<body>
  <h1>Historial del Alumno</h1>
  <p><strong>Alumno:</strong> {{ $student->nombre }}
     <br><strong>Grado:</strong> {{ $student->grade->nombre ?? '' }} {{ $student->grade->seccion ?? '' }}
  </p>

  <h2>Asistencias</h2>
  <table>
    <thead>
      <tr>
        <th>Fecha</th>
        <th>Curso</th>
        <th>Estado</th>
        <th>Nota</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($attendance as $a)
        <tr>
          <td>{{ \Carbon\Carbon::parse($a->date)->format('d/m/Y') }}</td>
          <td>{{ $a->course->nombre ?? $a->course_id }}</td>
          <td>{{ $a->status }}</td>
          <td>{{ $a->note }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="muted">Sin registros.</td></tr>
      @endforelse
    </tbody>
  </table>

  <h2>Tareas</h2>
  <table>
    <thead>
      <tr>
        <th>Fecha</th>
        <th>Curso</th>
        <th>Estado</th>
        <th>Nota</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($homeworks as $h)
        <tr>
          <td>{{ \Carbon\Carbon::parse($h->date)->format('d/m/Y') }}</td>
          <td>{{ $h->course->nombre ?? $h->course_id }}</td>
          <td>{{ $h->status }}</td>
          <td>{{ $h->note }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="muted">Sin registros.</td></tr>
      @endforelse
    </tbody>
  </table>

  <p class="muted">Generado: {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>
