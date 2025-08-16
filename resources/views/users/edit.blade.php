<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Editar usuario
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded p-6">
                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <x-input-label for="name" :value="__('Nombre')" />
                        <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="last_name" :value="__('Apellido')" />
                        <x-text-input id="last_name" class="block mt-1 w-full" type="text" name="last_name" :value="old('last_name', $user->last_name)" required />
                        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- No se incluye el campo de contraseña aquí por defecto para edición,
                         ya que la actualización de contraseña suele manejarse por separado por seguridad.
                         Si necesitas actualizar la contraseña, considera un formulario dedicado. --}}

                    <div class="mb-4">
                        <x-input-label for="type" :value="__('Tipo de usuario')" />
                        <select name="type" id="type" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm block mt-1 w-full" required>
                            <option value="0" @selected(old('type', $user->type) == 0)>Administrador</option>
                            <option value="1" @selected(old('type', $user->type) == 1)>Bibliotecario</option>
                            <option value="2" @selected(old('type', $user->type) == 2)>Docente</option>
                            <option value="3" @selected(old('type', $user->type) == 3)>Estudiante</option>
                            <option value="4" @selected(old('type', $user->type) == 4)>Personal</option>
                            <option value="5" @selected(old('type', $user->type) == 5)>Visitante</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="dui" :value="__('DUI')" />
                        <x-text-input id="dui" class="block mt-1 w-full" type="text" name="dui" :value="old('dui', $user->dui)" />
                        <x-input-error :messages="$errors->get('dui')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="nie" :value="__('NIE')" />
                        <x-text-input id="nie" class="block mt-1 w-full" type="text" name="nie" :value="old('nie', $user->nie)" />
                        <x-input-error :messages="$errors->get('nie')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="phone" :value="__('Teléfono')" />
                        <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone', $user->phone)" />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="section_id" :value="__('ID de Sección')" />
                        <x-text-input id="section_id" class="block mt-1 w-full" type="number" name="section_id" :value="old('section_id', $user->section_id)" />
                        <x-input-error :messages="$errors->get('section_id')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-300 dark:hover:bg-gray-600 focus:bg-gray-300 dark:focus:bg-gray-600 active:bg-gray-400 dark:active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 mr-2">
                            Cancelar
                        </a>
                        <x-primary-button>
                            Actualizar Usuario
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
