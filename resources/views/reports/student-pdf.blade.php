<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Reporte por alumno</title>
<style>
body{font-family:DejaVu Sans, sans-serif; font-size:12px; color:#111;}
h3{margin:0 0 8px 0;}
h4{margin:14px 0 6px 0;}
table{width:100%; border-collapse:collapse;}
th,td{border:1px solid #888; padding:6px 8px; vertical-align:top;}
th{background:#f5f5f5;}
.small{color:#666; font-size:11px;}
</style>
</head>
<body>
  <h3>Reporte por alumno</h3>
  <div class="small">
    Alumno: <strong>{{ $student->name }}</strong> ({{ $student->codigo_personal }})<br>
    Rango: {{ $desde }} — {{ $hasta }}
  </div>

  <h4>Inasistencias / Justificados</h4>
  <table>
    <thead><tr><th>#</th><th>Fecha</th><th>Estado</th><th>Observación</th></tr></thead>
    <tbody>
      @forelse($ausencias as $i=>$a)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $a->fecha }}</td>
          <td>{{ ucfirst($a->estado) }}</td>
          <td>{{ $a->observacion }}</td>
        </tr>
      @empty
        <tr><td colspan="4">Sin registros.</td></tr>
      @endforelse
    </tbody>
  </table>

  <h4 style="margin-top:16px;">Tareas no entregadas</h4>
  <table>
    <thead><tr><th>#</th><th>Fecha</th><th>Tarea</th><th>Curso</th><th>Observación</th></tr></thead>
    <tbody>
      @forelse($noEntregas as $i=>$r)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ \Illuminate\Support\Carbon::parse($r->fecha_entrega)->format('Y-m-d') }}</td>
          <td>{{ $r->titulo }}</td>
          <td>{{ $r->curso_codigo }} — {{ $r->curso_nombre }}</td>
          <td>{{ $r->observacion }}</td>
        </tr>
      @empty
        <tr><td colspan="5">Sin registros.</td></tr>
      @endforelse
    </tbody>
  </table>

  <p class="small" style="margin-top:18px;">Generado por SIGAD — {{ now()->format('Y-m-d H:i') }}</p>
</body>
</html>
