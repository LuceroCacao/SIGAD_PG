@extends('layouts.sigad')
@section('title','SIGAD – Dashboard')
@section('breadcrumb','Dashboard')


@section('content')
{{-- KPIs --}}
<section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
@php($cards = [
['t'=>'Alumnos activos','v'=>$metrics['alumnos'] ?? 0,'delta'=>'+12'],
['t'=>'Docentes','v'=>$metrics['docentes'] ?? 0,'delta'=>'+1'],
['t'=>'Cursos','v'=>$metrics['cursos'] ?? 0,'delta'=>'+3'],
['t'=>'Avisos pendientes','v'=>$metrics['avisos'] ?? 0,'delta'=>'-2'],
])
@endphp


@foreach($cards as $c)
<article class="card rounded-2xl p-5 shadow-suave">
<p class="text-sm text-gray-400">{{ $c['t'] }}</p>
<div class="mt-2 flex items-end gap-3">
<span class="text-3xl font-bold">{{ $c['v'] }}</span>
<span class="text-xs px-2 py-0.5 rounded-full bg-white/5 border border-white/10 @if(str_starts_with($c['delta'],'-')) text-red-300 @else text-emerald-300 @endif">{{ $c['delta'] }}</span>
</div>
</article>
@endforeach
</section>


{{-- Gráficas + Tabla --}}
<section class="mt-6 grid grid-cols-1 xl:grid-cols-3 gap-5">
<article class="xl:col-span-2 card rounded-2xl p-5 shadow-suave">
<div class="flex items-center justify-between">
<h2 class="text-lg font-semibold">Rendimiento académico (últimas 8 semanas)</h2>
<button class="text-xs px-2.5 py-1 rounded-lg bg-[var(--acento)] text-gray-900 font-semibold hover:bg-[var(--acentoHover)]">Descargar</button>
</div>
<canvas id="chartLine" class="mt-4"></canvas>
</article>


<article class="card rounded-2xl p-5 shadow-suave">
<h2 class="text-lg font-semibold">Asistencia promedio (%)</h2>
<canvas id="chartDonut" class="mt-4"></canvas>
<ul class="mt-4 text-sm text-gray-400 grid grid-cols-2 gap-2">
<li><span class="inline-block h-3 w-3 rounded ring-brand mr-2"></span>Matutina</li>
<li><span class="inline-block h-3 w-3 rounded bg-[var(--acento)] mr-2"></span>Vespertina</li>
</ul>
</article>
</section>


{{-- Últimas acciones --}}
<section class="mt-6 card rounded-2xl p-5 shadow-suave">
<div class="flex items-center justify-between">
<h2 class="text-lg font-semibold">Últimos movimientos</h2>
<a href="#" class="text-sm text-[var(--acento)] hover:text-[var(--acentoHover)]">Ver todo</a>
</div>
<div class="mt-3 overflow-x-auto">
<table class="min-w-full text-sm">
<thead class="text-gray-400">
<tr class="text-left">
<th class="py-2 pr-4">Fecha</th>
<th class="py-2 pr-4">Usuario</th>
<th class="py-2 pr-4">Acción</th>
<th class="py-2 pr-4">Estado</th>
</tr>
</thead>
<tbody class="divide-y divide-white/5">
@foreach(($logs ?? []) as $r)
<tr>
<td class="py-2 pr-4">{{ $r['fecha'] }}</td>
@endpush