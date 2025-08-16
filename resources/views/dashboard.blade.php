<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Bienvenido, {{ Auth::user()->name }} {{ Auth::user()->last_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700 dark:text-gray-300 text-lg">
                    Rol:
                    <strong class="font-medium">
                        {{-- La expresión 'match' debe estar completamente dentro de las llaves de Blade --}}
                        {{ match(Auth::user()->type) {
                            0 => 'Administrador',
                            1 => 'Bibliotecario',
                            2 => 'Docente',
                            3 => 'Estudiante',
                            4 => 'Personal',
                            5 => 'Visitante',
                            default => 'Desconocido'
                        } }} {{-- Aquí estaba el paréntesis de cierre faltante --}}
                    </strong>
                </p>

                <p class="mt-4 text-gray-700 dark:text-gray-300">Estás logueado correctamente.</p>
            </div>
        </div>
    </div>
</x-app-layout>
