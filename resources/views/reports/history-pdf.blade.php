<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Historial de Reportes</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    h1 { margin: 0 0 8px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 6px; }
    th { background: #f4f4f4; }
  </style>
</head>
<body>
  <h1>Historial de reportes</h1>
  <p>
    <strong>Carnet:</strong> {{ $student->carnet }}<br>
    <strong>Nombre:</strong> {{ $student->nombre }}<br>
    <strong>Grado:</strong> {{ $student->grado }}
  </p>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Tipo</th>
        <th>Descripción</th>
        <th>Fecha</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($reports as $i => $r)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $r->type ?? '-' }}</td>
          <td>{{ $r->description ?? '-' }}</td>
          <td>{{ \Carbon\Carbon::parse($r->created_at)->format('d/m/Y H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="4">Sin reportes.</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
