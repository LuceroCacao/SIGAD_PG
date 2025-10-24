@extends('layouts.app')

@section('content')
<h1>Asignar docente a: {{ $course->nombre }}</h1>

@include('partials.flash')

{{-- Caso A: FK teacher_id --}}
@if(Schema::hasColumn('courses','teacher_id'))
  <form action="{{ route('courses.assign-teachers.update', $course) }}" method="POST" class="mt-3">
    @csrf
    <label for="teacher_id" class="block mb-2">Docente</label>
    <select id="teacher_id" name="teacher_id" class="border rounded p-2">
      <option value="">-- Seleccione --</option>
      @foreach($teachers as $t)
        <option value="{{ $t->id }}" @selected(($selected ?? null) == $t->id)>{{ $t->name }}</option>
      @endforeach
    </select>
    <button class="btn btn-primary mt-3">Guardar</button>
  </form>
@else
  {{-- Caso B: many-to-many --}}
  <form action="{{ route('courses.assign-teachers.update', $course) }}" method="POST" class="mt-3">
    @csrf
    <label for="teachers" class="block mb-2">Docentes</label>
    <select id="teachers" name="teachers[]" multiple size="10" class="w-full border rounded p-2">
      @foreach($teachers as $t)
        <option value="{{ $t->id }}" @selected(in_array($t->id, $selectedMany ?? []))>{{ $t->name }}</option>
      @endforeach
    </select>
    <button class="btn btn-primary mt-3">Guardar</button>
  </form>
@endif
@endsection
