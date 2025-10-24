<!doctype html>
<html>
<head>
<meta charset="utf-8">
<style>
body{ font-family: DejaVu Sans, sans-serif; font-size:12px; }
h3{ margin:0 0 8px 0; }
table{ width:100%; border-collapse:collapse; margin-top:8px; }
th,td{ border:1px solid #888; padding:6px; }
.small{ color:#666; font-size:11px; }
</style>
</head>
<body>
  <h3>Reporte de Ausencias</h3>
  <div class="small">
    Curso: {{ $course->codigo }} — {{ $course->nombre }}<br>
    Fecha: {{ $fecha }}
  </div>

  <table>
    <thead><tr><th>#</th><th>Alumno</th><th>Estado</th><th>Observación</th></tr></thead>
    <tbody>
      @forelse($ausentes as $i => $a)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $a->student->name }} ({{ $a->student->codigo_personal }})</td>
          <td>{{ ucfirst($a->estado) }}</td>
          <td>{{ $a->observacion }}</td>
        </tr>
      @empty
        <tr><td colspan="4">No hay ausentes/justificados.</td></tr>
      @endforelse
    </tbody>
  </table>
  <p class="small">Firma del encargado: ___________________________</p>
</body>
</html>
