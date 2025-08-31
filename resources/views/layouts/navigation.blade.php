<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <span class="ml-2 text-xl font-bold text-gray-800">AppAlumnos</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="nav-link-elegant">
                        {{ __('Tablero') }}
                    </x-nav-link>
                    
                    <!-- ENLACE PARA ADMINISTRADORES - VERSIÓN ESCRITORIO -->
                    @can('viewAny', App\Models\User::class)
                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="nav-link-elegant">
                        {{ __('Administrar Usuarios') }}
                    </x-nav-link>
                    @endcan
                </div>
            </div>

            <!-- Settings Links (SIN DROPDOWN) - ESTILO ELEGANTE -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="flex items-center space-x-8 bg-gray-50 rounded-lg px-6 py-2 shadow-sm border border-gray-200"> <!-- Aumenté space-x-8 y px-6 -->
                    
                    <a href="{{ route('profile.edit') }}" class="nav-button-elegant">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <!-- Aumenté mr-1 a mr-2 -->
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ __('Perfil') }}
                    </a>
                    
                    <div class="h-6 w-px bg-gray-300 mx-2"></div> <!-- Aumenté h-4 a h-6 y agregué mx-2 -->

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-button-elegant text-red-600 hover:text-red-700">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"> <!-- Aumenté mr-1 a mr-2 -->
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            {{ __('Desconectarse') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Tablero') }}
            </x-responsive-nav-link>
            
            <!-- ENLACE PARA ADMINISTRADORES - VERSIÓN MÓVIL -->
            @can('viewAny', App\Models\User::class)
            <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                {{ __('Administrar Usuarios') }}
            </x-responsive-nav-link>
            @endcan
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
    /* Estilos elegantes personalizados */
    .nav-link-elegant {
        @apply relative text-gray-700 hover:text-indigo-600 font-medium transition-colors duration-200;
    }
    
    .nav-link-elegant::after {
        content: '';
        @apply absolute bottom-0 left-0 w-0 h-0.5 bg-indigo-600 transition-all duration-200;
    }
    
    .nav-link-elegant:hover::after {
        @apply w-full;
    }
    
    .nav-button-elegant {
        @apply flex items-center text-sm font-medium text-gray-600 hover:text-indigo-600 transition-colors duration-200 px-3 py-2 rounded-md hover:bg-gray-100; /* Aumenté px-2 a px-3 */
    }
    
    .nav-button-elegant:hover {
        @apply transform transition-transform duration-150;
    }
</style>
