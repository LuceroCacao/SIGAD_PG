<nav x-data="{ open: false }" class="border-b" style="border-color:#E5E7EB;background:white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14">
            
            <!-- Logo + Nombre del sistema -->
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/lmaa-logo.png') }}" class="h-8 w-8 rounded-md" alt="LMAA">
                <span class="font-semibold text-lg" style="color:var(--corinto)">SIGAD</span>
            </div>

            <!-- Menú principal -->
            <div class="hidden sm:flex sm:items-center sm:space-x-6">
                <a href="{{ route('students.index') }}" 
                   class="text-gray-700 hover:text-[var(--corinto)] font-medium">
                    Estudiantes
                </a>
                <a href="{{ route('teachers.index') }}" 
                   class="text-gray-700 hover:text-[var(--corinto)] font-medium">
                    Docentes
                </a>
                <a href="{{ route('grades.index') }}" 
                   class="text-gray-700 hover:text-[var(--corinto)] font-medium">
                    Grados
                </a>
                <a href="{{ route('courses.index') }}" 
                   class="text-gray-700 hover:text-[var(--corinto)] font-medium">
                    Cursos
                </a>
            </div>

            <!-- Menú de usuario -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                @include('layouts.partials.user-menu')
            </div>

            <!-- Botón móvil -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                        class="p-2 rounded-md text-gray-600 hover:text-[var(--corinto)] focus:outline-none">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

 <!-- Menú móvil -->
    <div x-show="open" class="sm:hidden bg-white border-t border-gray-200">
    <div class="px-4 py-3 space-y-1">
        <a href="{{ route('students.index') }}" class="block text-gray-700 hover:text-[var(--corinto)]">
            Estudiantes
        </a>
        <a href="{{ route('teachers.index') }}" class="block text-gray-700 hover:text-[var(--corinto)]">
            Docentes
        </a>
        <a href="{{ route('grades.index') }}" class="block text-gray-700 hover:text-[var(--corinto)]">
            Grados
        </a>
        <a href="{{ route('courses.index') }}" class="block text-gray-700 hover:text-[var(--corinto)]">
            Cursos
        </a>
    </div>
    <div class="border-t border-gray-100 px-4 py-2">
        @include('layouts.partials.user-menu')
    </div>
    </div>

        <div class="border-t border-gray-100 px-4 py-2">
            @include('layouts.partials.user-menu')
        </div>
    </div>
</nav>
