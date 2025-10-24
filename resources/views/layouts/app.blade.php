<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SIGAD - Liceo Miguel Ángel Asturias') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root{
            --corinto:#6A0B1B;
            --dorado:#F2B705;
            --gris:#F5F5F5;
        }
        /* Marca de agua institucional */
        body{
            background-color: var(--gris);
            background-image: url("{{ asset('logo.png') }}");
            background-repeat: no-repeat;
            background-position: right 45px bottom 45px;
            background-size: 150px; /* tamaño sobrio */
        }
        .nav-link{ transition: color .15s ease; }
        .nav-link:hover{ color: var(--dorado); }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 dark:text-gray-100">
    <div class="min-h-screen flex flex-col">

        {{-- TOPBAR --}}
        <nav class="sticky top-0 z-40 bg-[var(--corinto)] text-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-16 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="LMAA" class="h-9 w-9 rounded-full ring-2 ring-[var(--dorado)] object-cover">
                        <span class="text-xl font-semibold tracking-wide">SIGAD</span>
                    </a>

                    <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'text-[var(--dorado)]' : '' }}">Dashboard</a>

                        <a href="{{ route('students.index') }}"
                           class="nav-link {{ request()->is('students*') ? 'text-[var(--dorado)]' : '' }}">Estudiantes</a>

                        <a class="nav-link {{ request()->is('teachers*') ? 'text-[var(--dorado)]' : '' }}"
                         href="{{ route('teachers.index') }}">Docentes</a>
                         <a href="{{ route('grades.index') }}"
                            class="nav-link {{ request()->is('grades*') ? 'text-[var(--dorado)]' : '' }}">
                            Grados
                        </a>

                        <a class="nav-link" href="#">Reportes</a>
                        <span class="opacity-40">|</span>php artisan migrate
                        <span class="font-semibold">Admin SIGAD</span>
                    </div>
                </div>
            </div>
        </nav>

        {{-- HEADER DORADO (opcional, usado por algunos componentes) --}}
        @isset($header)
            <header class="bg-[var(--dorado)] text-[var(--corinto)]">
                <div class="max-w-7xl mx-auto py-4 px-6 text-lg font-semibold">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- CONTENIDO --}}
        <main class="flex-1 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                {{-- Flash de estado --}}
                @if (session('status'))
                    <div class="mb-4 rounded-md bg-green-50 p-4 text-green-800">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Errores de validación --}}
                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 p-4 text-red-800">
                        <strong class="font-semibold">Revise los campos:</strong>
                        <ul class="list-disc ps-5 mt-2 space-y-1">
                            @foreach($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Soporta componentes (<x-app-layout>) y vistas con @extends/@section --}}
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset

            </div>
        </main>

        {{-- FOOTER --}}
        <footer class="bg-[var(--corinto)] text-white py-4">
            <div class="text-center text-xs sm:text-sm">
                © {{ date('Y') }} Liceo Miguel Ángel Asturias — Cobán, A.V.
                <span class="block text-[var(--dorado)] font-semibold">Dinamismo y Tecnología</span>
            </div>
        </footer>
    </div>
</body>
</html>
