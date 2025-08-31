<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Usuario - DocentesAlumnos</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalles de Usuario') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex items-center space-x-4 mb-6">
                            <img src="{{ asset('storage/' . $user->photo_path) }}" alt="Foto de perfil" class="h-20 w-20 rounded-full object-cover">
                            <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h2 class="text-lg font-semibold mb-2">Información Personal</h2>
                                <p><strong>Email:</strong> {{ $user->email }}</p>
                                <p class="mt-2">
                                    <strong>Teléfono:</strong> 
                                    @if($user->phone)
                                        <a href="https://wa.me/{{ env('WHATSAPP_PREFIX', '51') }}{{ $user->phone }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                            {{ $user->phone }}
                                        </a>
                                    @else
                                        <span class="text-gray-400">No especificado</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div>
                                <h2 class="text-lg font-semibold mb-2">Información Profesional</h2>
                                <p>
                                    <strong>Enlace profesional:</strong> 
                                    @if($user->professional_url)
                                        <a href="{{ $user->professional_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 break-words">
                                            {{ $user->professional_url }}
                                        </a>
                                    @else
                                        <span class="text-gray-400">No especificado</span>
                                    @endif
                                </p>
                                <p class="mt-2">
                                    <strong>Rol:</strong> 
                                    <span class="px-2 py-1 bg-{{ $user->is_admin ? 'purple' : 'blue' }}-100 text-{{ $user->is_admin ? 'purple' : 'blue' }}-800 text-xs font-medium rounded-full">
                                        {{ $user->is_admin ? 'Administrador' : 'Alumno' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="mt-8">
                            <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Volver al listado
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-app-layout>
</body>
</html>