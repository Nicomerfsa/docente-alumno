<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - AppAlumnos</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Usuario') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form method="POST" action="{{ route('admin.users.update', $user) }}">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700">Teléfono</label>
                                    <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="professional_url" class="block text-sm font-medium text-gray-700">Enlace profesional</label>
                                    <input type="url" name="professional_url" id="professional_url" value="{{ old('professional_url', $user->professional_url) }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('professional_url') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                                </div>

                                @can('updateAdmin', $user)
                                <div>
                                    <label for="is_admin" class="block text-sm font-medium text-gray-700">Rol</label>
                                    <select name="is_admin" id="is_admin" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="0" {{ !$user->is_admin ? 'selected' : '' }}>Alumno</option>
                                        <option value="1" {{ $user->is_admin ? 'selected' : '' }}>Administrador</option>
                                    </select>
                                </div>
                                @endcan
                            </div>

                            <div class="mt-6 flex justify-end space-x-8">
                                <a href="{{ route('admin.users.index') }}" class="px-5 py-2 bg-gray-500 text-white font-bold rounded-md hover:bg-gray-600 transition duration-200">
                                    Cancelar
                                </a>
                                <button type="submit" class="px-5 py-2 bg-green-500 text-white font-bold rounded-md hover:bg-green-600 transition duration-200">>
                                    Actualizar Datos
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </x-app-layout>
</body>
</html>