<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Digital Safety') }} - @yield('title', 'Dashboard')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="h-full bg-surface-100 dark:bg-secondary-900" x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('darkMode') === 'true' }" 
      :class="{ 'dark': darkMode }"
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))">
    
    <div class="min-h-full">
        <!-- Mobile sidebar overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 bg-secondary-900/80 lg:hidden"
             @click="sidebarOpen = false">
        </div>

        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-72 flex flex-col bg-white dark:bg-secondary-800 border-r border-secondary-200 dark:border-secondary-700 transition-transform duration-300 ease-in-out lg:translate-x-0"
               :class="{ '-translate-x-full': !sidebarOpen, 'translate-x-0': sidebarOpen }"
               @click.away="sidebarOpen = false">
            
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center justify-between px-6 py-5 border-b border-secondary-200 dark:border-secondary-700">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="Digital Safety" class="h-10 w-auto">
                    <div>
                        <h1 class="text-lg font-bold text-secondary-900 dark:text-white">Digital Safety</h1>
                        <p class="text-xs text-secondary-500 dark:text-secondary-400">Plateforme HSE</p>
                    </div>
                </div>
                <!-- Close button for mobile -->
                <button @click="sidebarOpen = false" class="lg:hidden p-2 text-secondary-400 hover:text-secondary-600 dark:hover:text-white">
                    <x-icon name="x-mark" class="w-6 h-6" />
                </button>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto scrollbar-thin min-h-0">
                <!-- Main Navigation -->
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" 
                       class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <x-icon name="dashboard" class="nav-item-icon" />
                        <span>Tableau de bord</span>
                    </a>
                    
                    <a href="{{ route('sites.index') }}" 
                       class="nav-item {{ request()->routeIs('sites.*') ? 'active' : '' }}">
                        <x-icon name="location" class="nav-item-icon" />
                        <span>Sites</span>
                    </a>
                    
                    <a href="{{ route('projets.index') }}" 
                       class="nav-item {{ request()->routeIs('projets.*') ? 'active' : '' }}">
                        <x-icon name="building" class="nav-item-icon" />
                        <span>Projets</span>
                    </a>
                    
                    <a href="{{ route('users.index') }}" 
                       class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <x-icon name="users" class="nav-item-icon" />
                        <span>Utilisateurs</span>
                    </a>
                    
                    <a href="{{ route('documents.index') }}" 
                       class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                        <x-icon name="document" class="nav-item-icon" />
                        <span>Documents</span>
                    </a>
                    
                    <a href="{{ route('sensibilisations.index') }}" 
                       class="nav-item {{ request()->routeIs('sensibilisations.*') ? 'active' : '' }}">
                        <x-icon name="info" class="nav-item-icon" />
                        <span>Sensibilisations</span>
                    </a>
                    
                    <a href="{{ route('tasks.index') }}" 
                       class="nav-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                        <x-icon name="clipboard" class="nav-item-icon" />
                        <span>Tâches</span>
                    </a>
                    
                    <a href="{{ route('users_lists.index') }}" 
                       class="nav-item {{ request()->routeIs('users_lists.*') ? 'active' : '' }}">
                        <x-icon name="list-bullet" class="nav-item-icon" />
                        <span>Affectations</span>
                    </a>
                </div>
                
                <!-- Alerts Section -->
                <div class="pt-6">
                    <p class="px-3 mb-3 text-xs font-semibold text-secondary-400 uppercase tracking-wider">
                        Alertes & Risques
                    </p>
                    
                    <a href="{{ route('emergencies.index') }}" 
                       class="nav-item {{ request()->routeIs('emergencies.*') ? 'active' : '' }}">
                        <x-icon name="bell" class="nav-item-icon text-danger-500" />
                        <span>Urgences</span>
                    </a>
                    
                    <a href="{{ route('risks.index') }}" 
                       class="nav-item {{ request()->routeIs('risks.*') ? 'active' : '' }}">
                        <x-icon name="shield-exclamation" class="nav-item-icon text-warning-500" />
                        <span>Risques</span>
                    </a>
                    
                    <a href="{{ route('incidents.index') }}" 
                       class="nav-item {{ request()->routeIs('incidents.*') ? 'active' : '' }}">
                        <x-icon name="bolt" class="nav-item-icon text-info-500" />
                        <span>Incidents</span>
                    </a>
                    
                    <a href="{{ route('analyses.index') }}" 
                       class="nav-item {{ request()->routeIs('analyses.*') ? 'active' : '' }}">
                        <x-icon name="chart-bar" class="nav-item-icon" />
                        <span>Analyses</span>
                    </a>
                </div>
            </nav>
            
            <!-- User Menu -->
            <div class="flex-shrink-0 border-t border-secondary-200 dark:border-secondary-700 p-4 bg-white dark:bg-secondary-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                        <span class="text-sm font-semibold text-primary-600 dark:text-primary-400">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-secondary-900 dark:text-white truncate">
                            {{ Auth::user()->name ?? 'Utilisateur' }}
                        </p>
                        <p class="text-xs text-secondary-500 dark:text-secondary-400 truncate">
                            {{ Auth::user()->email ?? '' }}
                        </p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 text-secondary-400 hover:text-danger-500 transition-colors" title="Déconnexion">
                            <x-icon name="arrow-right-on-rectangle" class="w-5 h-5" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="lg:pl-72">
            <!-- Top Header -->
            <header class="sticky top-0 z-30 bg-white/80 dark:bg-secondary-800/80 backdrop-blur-md border-b border-secondary-200 dark:border-secondary-700">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                    <!-- Mobile menu button -->
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 text-secondary-500 hover:text-secondary-900 dark:text-secondary-400 dark:hover:text-white">
                        <x-icon name="bars-3" class="w-6 h-6" />
                    </button>
                    
                    <!-- Page Title (Desktop) -->
                    <div class="hidden lg:block">
                        <h1 class="text-lg font-semibold text-secondary-900 dark:text-white">
                            @yield('page-title', 'Tableau de bord')
                        </h1>
                    </div>
                    
                    <!-- Search (Optional) -->
                    <div class="flex-1 max-w-md mx-4 hidden sm:block">
                        <div class="relative">
                            <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-secondary-400" />
                            <input type="search" placeholder="Rechercher..." 
                                   class="w-full pl-10 pr-4 py-2 text-sm bg-secondary-100 dark:bg-secondary-700 border-0 rounded-lg focus:ring-2 focus:ring-primary-500 text-secondary-900 dark:text-white placeholder-secondary-400">
                        </div>
                    </div>
                    
                    <!-- Right Actions -->
                    <div class="flex items-center gap-2">
                        <!-- Dark Mode Toggle -->
                        <button @click="darkMode = !darkMode" 
                                class="p-2 text-secondary-500 hover:text-secondary-900 dark:text-secondary-400 dark:hover:text-white transition-colors">
                            <x-icon x-show="!darkMode" name="moon" class="w-5 h-5" />
                            <x-icon x-show="darkMode" name="sun" class="w-5 h-5" />
                        </button>
                        
                        <!-- Notifications -->
                        <button class="p-2 text-secondary-500 hover:text-secondary-900 dark:text-secondary-400 dark:hover:text-white transition-colors relative">
                            <x-icon name="bell" class="w-5 h-5" />
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-danger-500 rounded-full"></span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6">
                        <x-alert variant="success" dismissible>
                            {{ session('success') }}
                        </x-alert>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6">
                        <x-alert variant="danger" dismissible>
                            {{ session('error') }}
                        </x-alert>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="mb-6">
                        <x-alert variant="danger" title="Erreurs de validation" dismissible>
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-alert>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    @stack('scripts')
    
    {{-- Chatbot IA SafetyBot --}}
    @auth
        @include('components.chatbot')
    @endauth
</body>
</html>
