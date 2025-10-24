<aside class="w-72 hidden md:block bg-gray-900/60 glass border-r border-white/10">
<div class="p-5 flex items-center gap-3">
<img src="/img/logo-sigad.svg" alt="SIGAD" class="h-9 w-9"/>
<div>
<p class="text-sm text-gray-400 leading-none">LMAA</p>
<p class="text-lg font-semibold tracking-wide text-acento">SIGAD</p>
</div>
</div>
<nav class="px-3 pb-6 space-y-1">
@php($items = [
['ruta'=>route('dashboard'),'icon'=>'home','txt'=>'Dashboard'],
['ruta'=>'#','icon'=>'users','txt'=>'Alumnos'],
['ruta'=>'#','icon'=>'graduation-cap','txt'=>'Docentes'],
['ruta'=>'#','icon'=>'book-open','txt'=>'Cursos'],
['ruta'=>'#','icon'=>'clipboard-list','txt'=>'Asignaciones'],
['ruta'=>'#','icon'=>'bar-chart-2','txt'=>'Reportes'],
['ruta'=>'#','icon'=>'settings','txt'=>'Configuración'],
])
@endphp


@foreach($items as $i)
<a href="{{ $i['ruta'] }}" class="group flex items-center gap-3 px-3 py-2 rounded-xl text-gray-300 hover:text-white hover:bg-white/5">
{{-- Lucide icons vía SVG inline minimal --}}
@if($i['icon']==='home')
<svg class="h-5 w-5 text-acento" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
@elseif($i['icon']==='users')
<svg class="h-5 w-5 text-acento" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 14a4 4 0 1 1 6 0v2M2 16a6 6 0 0 1 12 0v2M9 10a4 4 0 1 1 8 0"/></svg>
@elseif($i['icon']==='graduation-cap')
<svg class="h-5 w-5 text-acento" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m12 4 9 5-9 5-9-5 9-5Zm0 10v6"/></svg>
@elseif($i['icon']==='book-open')
<svg class="h-5 w-5 text-acento" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h7a4 4 0 0 1 4 4v10H7a4 4 0 0 0-4 4V5Zm18 0h-7a4 4 0 0 0-4 4v10h7a4 4 0 0 1 4 4V5Z"/></svg>
@elseif($i['icon']==='clipboard-list')
<svg class="h-5 w-5 text-acento" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5h6M9 8h6M7 12h10M7 16h10M7 20h10"/></svg>
@elseif($i['icon']==='bar-chart-2')
<svg class="h-5 w-5 text-acento" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 17v-6M12 17V7M17 17v-3"/></svg>
@elseif($i['icon']==='settings')
<svg class="h-5 w-5 text-acento" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06A1.65 1.65 0 0 0 15 19.4a1.65 1.65 0 0 0-1 .6 1.65 1.65 0 0 0-.33 1.82l-.06.06a2 2 0 1 1-2.83 2.83l-.06-.06A1.65 1.65 0 0 0 8.6 21a1.65 1.65 0 0 0-1.82-.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-.6-1 1.65 1.65 0 0 0-1.82-.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 3 8.6a1.65 1.65 0 0 0 .33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 8.6 3a1.65 1.65 0 0 0 1-.6 1.65 1.65 0 0 0 .33-1.82l.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 15 2.6a1.65 1.65 0 0 0 1 .6 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 21.4 9a1.65 1.65 0 0 0 .6 1 .65 1.65 0 0 0 1.82.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 21.4 15Z"/></svg>
@endif
<span class="text-sm font-medium">{{ $i['txt'] }}</span>
</a>
@endforeach
</nav>
</aside>