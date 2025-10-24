<!DOCTYPE html>
<html lang="es" class="h-full bg-gray-900">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<title>@yield('title','SIGAD – Panel')</title>


{{-- Tailwind vía CDN para desarrollo (puedes migrar a Vite cuando gustes) --}}
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
theme: {
extend: {
colors: {
corinto: '#7A001E',
grisosc: '#111827',
gris: '#1F2937',
grisTxt: '#6B7280',
acento: '#FBBF24',
acentoHover: '#F59E0B'
},
boxShadow: {
suave: '0 10px 25px -10px rgba(0,0,0,.35)'
}
}
}
}
</script>


{{-- Inter --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">


<style>
:root{
--corinto:#7A001E; --grisosc:#111827; --gris:#1F2937; --grisTxt:#6B7280; --acento:#FBBF24; --acentoHover:#F59E0B;
}
html,body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,"Helvetica Neue",Arial,"Apple Color Emoji","Segoe UI Emoji"}
.glass{background:linear-gradient(180deg,rgba(255,255,255,.06),rgba(255,255,255,.02));backdrop-filter:saturate(140%) blur(8px)}
.card{background:var(--gris); border:1px solid rgba(255,255,255,.06)}
.ring-brand{box-shadow:0 0 0 2px var(--corinto) inset}
</style>
@stack('head')
</head>
<body class="min-h-full text-gray-200 bg-grisosc">
<div class="flex min-h-screen">
@include('partials.sidebar')


<div class="flex-1 flex flex-col">
@include('partials.topbar')
<main class="p-6 lg:p-8">
@yield('content')
</html>