<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Gestión de Usuarios
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-200">Listado de Usuarios</h3>

                {{-- Formulario de búsqueda --}}
                <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex space-x-2 items-center">
                    <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Buscar usuarios por nombre, apellido o email..."
                               class="flex-grow border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 px-4 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />

                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition ease-in-out duration-150">
                        Buscar
                    </button>
                    @if(request('search'))
                        <a href="{{ route('users.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition ease-in-out duration-150">
                            Limpiar
                        </a>
                    @endif
                </form>

                {{-- Botón para crear un nuevo usuario --}}
                <a href="{{ route('users.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
                   + Crear Usuario
                </a>

                <table class="w-full table-auto border-collapse text-gray-700 dark:text-gray-300">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">#</th>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Nombre</th>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Email</th>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Rol</th>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">DUI</th>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Sección</th>
                            <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-900">
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $user->name }} {{ $user->last_name }}</td>
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $user->email }}</td>
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">
                                    {{ match($user->type) {
                                        0 => 'Administrador',
                                        1 => 'Bibliotecario',
                                        2 => 'Docente',
                                        3 => 'Estudiante',
                                        4 => 'Personal',
                                        5 => 'Visitante',
                                        default => 'Desconocido'
                                    } }}
                                </td>
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $user->dui }}</td>
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $user->section_id }}</td>
                                <td class="border border-gray-300 dark:border-gray-700 px-4 py-2 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('users.edit', $user->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                            Editar
                                        </a>

                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('¿Estás seguro de eliminar este usuario?')"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Enlaces de paginación --}}
                <div class="mt-4">
                    {{ $users->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
