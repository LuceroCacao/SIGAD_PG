@extends('layouts.app')

@section('content')
<h1>Inscribir alumnos a: {{ $course->nombre }}</h1>

@include('partials.flash')

<form action="{{ route('courses.enroll-students.update', $course) }}" method="POST" class="mt-3">
  @csrf

  <label for="students" class="block mb-2">Alumnos (grado {{ $course->grade_id }})</label>
  <select id="students" name="students[]" multiple size="12" class="w-full border rounded p-2">
    @foreach($students as $s)
      <option value="{{ $s->id }}" @selected(in_array($s->id, $selected))>{{ $s->name }}</option>
    @endforeach
  </select>

  <button class="btn btn-primary mt-3">Guardar</button>
</form>
@endsection
