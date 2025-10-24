<header class="sticky top-0 z-20 border-b border-white/10 bg-gray-900/50 glass">
<div class="px-4 md:px-6 h-14 flex items-center justify-between">
<div class="flex items-center gap-3">
<button class="md:hidden inline-flex items-center justify-center h-9 w-9 rounded-xl bg-white/5 text-gray-300 hover:text-white hover:bg-white/10" onclick="document.querySelector('aside').classList.toggle('hidden')" aria-label="Abrir menú">
<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
</button>
<h1 class="text-sm md:text-base font-semibold tracking-wide">@yield('breadcrumb','Panel principal')</h1>
</div>
<div class="flex items-center gap-3">
<div class="relative">
<input class="bg-white/5 border border-white/10 rounded-xl px-3 h-9 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--acento)]" placeholder="Buscar..."/>
</div>
<button class="relative h-9 w-9 rounded-xl bg-white/5 hover:bg-white/10 inline-flex items-center justify-center">
<span class="absolute -top-1 -right-1 h-5 w-5 text-[10px] rounded-full bg-[var(--acento)] text-gray-900 font-bold grid place-content-center">3</span>
<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14h-2a2 2 0 0 1-2-2V7a4 4 0 1 0-8 0v5a2 2 0 0 1-2 2H2"/></svg>
</button>
<div class="h-9 w-9 rounded-xl ring-2 ring-white/10 overflow-hidden">
<img src="https://i.pravatar.cc/80?img=32" alt="Usuario"/>
</div>
</div>
</div>
</header>