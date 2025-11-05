<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Historial de Reportes</title>
  <style>
    * { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; }
    body { font-size: 12px; color: #222; }
    h1 { font-size: 18px; margin: 0 0 10px; }
    h2 { font-size: 14px; margin: 6px 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 6px; }
    th { background: #f5f5f5; text-align: left; }
    .muted { color: #666; font-size: 11px; }
  </style>
</head>
<body>
  <h1>Historial de reportes</h1>

  <h2>Alumno</h2>
  <table>
    <tr>
      <th>Carnet</th>
      <td>{{ $student->personal_code }}</td>
      <th>Nombre</th>
      <td>{{ $student->name }}</td>
    </tr>
    <tr>
      <th>Grado</th>
      <td colspan="3">
        {{ $student->grade_name ? $student->grade_name : 'Sin grado' }}
        @if($student->grade_level) • {{ $student->grade_level }} @endif
      </td>
    </tr>
  </table>

  <h2 style="margin-top:14px">Reportes</h2>
  <table>
    <thead>
      <tr>
        <th>Tipo</th>
        <th>Curso</th>
        <th>Descripción</th>
        <th>Fecha reporte</th>
        <th>Creado</th>
      </tr>
    </thead>
    <tbody>
    @forelse($reports as $r)
      <tr>
        <td>
          @if($r->kind === 'absence') Inasistencia
          @elseif($r->kind === 'no_delivery') No entrega
          @else {{ $r->kind }} @endif
        </td>
        <td>{{ $r->course_name ?: '—' }}</td>
        <td>{{ $r->description ?: '—' }}</td>
        <td>{{ \Carbon\Carbon::parse($r->report_date)->format('d/m/Y') }}</td>
        <td>{{ \Carbon\Carbon::parse($r->created_at)->format('d/m/Y H:i') }}</td>
      </tr>
    @empty
      <tr>
        <td colspan="5" style="text-align:center;">Sin reportes</td>
      </tr>
    @endforelse
    </tbody>
  </table>

  <p class="muted">Generado: {{ \Carbon\Carbon::parse($generated_at)->format('d/m/Y H:i') }}</p>
</body>
</html>
