<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Dashboard SIGAD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body style="font-family: system-ui, sans-serif; padding: 24px;">
  <h1>Dashboard SIGAD</h1>
  <p>Inicio de sesión correcto.</p>
  <p>
    <a href="{{ route('students.index') }}">Ir a Estudiantes</a> |
    <a href="{{ route('teachers.index') }}">Ir a Docentes</a>
  </p>
</body>
</html>
