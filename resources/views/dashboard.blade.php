<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('INICIO') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center">
                        <h1 class="text-2xl font-bold text-indigo-600 mb-4">¡Bienvenido a AppAlumnos!</h1>
                        <p class="text-gray-600">Sistema de gestión de docentes y alumnos</p>
                        
                        @can('viewAny', App\Models\User::class)
                        <div class="mt-6">
                            <p class="text-sm text-gray-500 mb-2">Como administrador, puedes:</p>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• Ver el listado completo de usuarios</li>
                                <li>• Gestionar perfiles de estudiantes</li>
                                <li>• Administrar el sistema</li>
                            </ul>
                        </div>
                        @else
                        <div class="mt-6">
                            <p class="text-sm text-gray-500 mb-2">Como estudiante, puedes:</p>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li>• Editar tu perfil personal</li>
                                <li>• Actualizar tu información de contacto</li>
                                <li>• Subir tu foto de perfil</li>
                            </ul>
                        </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


