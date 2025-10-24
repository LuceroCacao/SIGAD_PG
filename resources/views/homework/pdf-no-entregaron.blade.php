<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Reporte — No entregaron tarea</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  *{ box-sizing:border-box; }
  body{ font-family: DejaVu Sans, sans-serif; font-size:12px; color:#111; }
  h3{ margin:0 0 8px 0; }
  .meta{ color:#444; font-size:11px; margin-bottom:8px; }
  table{ width:100%; border-collapse:collapse; margin-top:6px; }
  th,td{ border:1px solid #888; padding:6px 8px; vertical-align:top; }
  th{ background:#f5f5f5; }
  .small{ color:#666; font-size:11px; }
  .footer{ margin-top:18px; display:flex; justify-content:space-between; }
  .firm{ margin-top:28px; }
</style>
</head>
<body>
  <h3>Reporte — No entregaron tarea</h3>

  <div class="meta">
    Curso: <strong>{{ $course->codigo }}</strong> — {{ $course->nombre }}<br>
    Tarea: <strong>{{ $homework->titulo }}</strong><br>
    Entrega: 
    <strong>
      {{ \Illuminate\Support\Carbon::parse($homework->fecha_entrega)->format('Y-m-d') }}
    </strong>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:40px;">#</th>
        <th>Alumno</th>
        <th style="width:45%;">Observación</th>
      </tr>
    </thead>
    <tbody>
      @forelse($no as $i => $s)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $s->name }} <span class="small">({{ $s->codigo_personal }})</span></td>
          <td>{{ $s->pivot->observacion }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="3" style="text-align:center; padding:18px;">
            Todos entregaron ✅
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    <div class="small">Generado por SIGAD • {{ now()->format('Y-m-d H:i') }}</div>
    <div class="firm small">Firma del encargado: ___________________________</div>
  </div>
</body>
</html>
