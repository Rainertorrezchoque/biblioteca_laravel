<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Libros') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-200">Listado de Libros</h3>

                {{-- Botón para crear un nuevo libro y formulario de búsqueda --}}
                <div class="mb-4 flex items-center justify-between">
                    <a href="{{ route('books.create') }}"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded inline-block">
                        + Nuevo Libro
                    </a>

                    {{-- Formulario de búsqueda --}}
                    <form method="GET" action="{{ route('books.index') }}" class="flex space-x-2 items-center">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Buscar libros por título..."
                            class="flex-grow border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 px-4 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                    
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition ease-in-out duration-150">
                            Buscar
                        </button>
                    
                        @if(request('search'))
                            <a href="{{ route('books.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition ease-in-out duration-150">
                                Limpiar
                            </a>
                        @endif
                    </form>
                </div>
                

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-4 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                
                {{-- Lógica para mostrar los resultados o un mensaje de no encontrado --}}
                @if ($books->isEmpty())
                    <div class="bg-yellow-100 text-yellow-700 p-4 mb-4 rounded">
                        No se encontraron libros que coincidan con su búsqueda.
                    </div>
                @else
                    <table class="w-full table-auto border-collapse text-gray-700 dark:text-gray-300">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Código</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Título</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">ISBN</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Edición</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Año</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Copias</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Ubicación</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-left">Estado</th>
                                <th class="border border-gray-300 dark:border-gray-600 px-4 py-2 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-900">
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $book->code }}</td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $book->title }}</td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $book->isbn }}</td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $book->edition }}</td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $book->publication_year }}</td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $book->total_copies }}</td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">{{ $book->location }}</td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2">
                                        @switch($book->status)
                                            @case(0)
                                                Disponible
                                                @break
                                            @case(1)
                                                Prestado
                                                @break
                                            @case(2)
                                                Reservado
                                                @break
                                            @case(3)
                                                Mantenimiento
                                                @break
                                            @default
                                                Desconocido
                                        @endswitch
                                    </td>
                                    <td class="border border-gray-300 dark:border-gray-700 px-4 py-2 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <a href="{{ route('books.edit', $book->id) }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                                Editar
                                            </a>

                                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('¿Estás seguro de eliminar este libro?')"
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
                @endif

                {{-- Enlaces de paginación --}}
                <div class="mt-4">
                    @if ($books instanceof \Illuminate\Pagination\AbstractPaginator)
                        {{ $books->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
