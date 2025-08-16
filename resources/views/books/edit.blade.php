<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Libro') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded p-6">

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                        <strong>¡Ups! Algo salió mal:</strong>
                        <ul class="mt-2 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('books.update', $book->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="code" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Código</label>
                        <input type="text" name="code" id="code" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" value="{{ old('code', $book->code) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="isbn" class="block font-medium text-sm text-gray-700 dark:text-gray-300">ISBN</label>
                        <input type="text" name="isbn" id="isbn" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" value="{{ old('isbn', $book->isbn) }}">
                    </div>

                    <div class="mb-4">
                        <label for="title" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Título</label>
                        <input type="text" name="title" id="title" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" value="{{ old('title', $book->title) }}" required>
                    </div>

                    <div class="mb-4">
                        {{-- Se cambió de un 'select' a un 'input' para entrada manual --}}
                        <label for="publisher_name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Editorial</label>
                        <input type="text" name="publisher_name" id="publisher_name" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" value="{{ old('publisher_name', $book->publisher->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="edition" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Edición</label>
                        <input type="text" name="edition" id="edition" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" value="{{ old('edition', $book->edition) }}">
                    </div>

                    <div class="mb-4">
                        <label for="publication_year" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Año de publicación</label>
                        <input type="number" name="publication_year" id="publication_year" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" min="1500" max="{{ date('Y') }}" value="{{ old('publication_year', $book->publication_year) }}">
                    </div>

                    <div class="mb-4">
                        <label for="category_id" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Categoría</label>
                        <select name="category_id" id="category_id" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                            <option value="">Seleccione una categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if(old('category_id', $book->category_id) == $category->id) selected @endif>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="total_copies" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Cantidad de copias</label>
                        <input type="number" name="total_copies" id="total_copies" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" min="0" value="{{ old('total_copies', $book->total_copies) }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="location" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Ubicación</label>
                        <input type="text" name="location" id="location" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" value="{{ old('location', $book->location) }}">
                    </div>

                    <div class="mb-6">
                        <label for="status" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Estado</label>
                        <select name="status" id="status" class="block w-full mt-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                            <option value="0" @if(old('status', $book->status) == 0) selected @endif>Disponible</option>
                            <option value="1" @if(old('status', $book->status) == 1) selected @endif>Prestado</option>
                            <option value="2" @if(old('status', $book->status) == 2) selected @endif>Reservado</option>
                            <option value="3" @if(old('status', $book->status) == 3) selected @endif>Mantenimiento</option>
                        </select>
                    </div>
                    
                    <div class="flex items-center justify-end mt-4">
                        <a href="{{ route('books.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:bg-gray-300 dark:focus:bg-gray-600 active:bg-gray-400 dark:active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 mr-2">
                            Cancelar
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            Actualizar Libro
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
