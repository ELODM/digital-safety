<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Digital Safety - Plateforme HSE OCP</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite('resources/css/app.css')
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #f8fafc 100%);
        }
        .dark .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        }
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .slide-up {
            animation: slideUp 0.8s ease-out forwards;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
</style>
</head>
<body class="h-full font-sans antialiased" x-data="{ darkMode: false }" :class="{ 'dark': darkMode }">
    <div class="min-h-full hero-gradient">
        <!-- Navigation -->
        <nav class="relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="Digital Safety" class="h-14 w-auto">
                        <div class="hidden sm:block">
                            <h1 class="text-xl font-bold text-secondary-900 dark:text-white">Digital Safety</h1>
                            <p class="text-xs text-primary-600 font-medium">Plateforme HSE OCP</p>
</div>
</div>

                    <!-- Navigation Links -->
                    <div class="flex items-center gap-4">
                        @guest
                            <a href="{{ route('login') }}" 
                               class="text-sm font-medium text-secondary-600 hover:text-secondary-900 dark:text-secondary-300 dark:hover:text-white transition-colors">
                                Connexion
                            </a>
                            <a href="{{ route('register') }}" 
                               class="btn btn-primary">
                                Créer un compte
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                Accéder au Dashboard
                            </a>
                        @endguest
                    </div>
 </div>
                </div>
            </nav>

        <!-- Hero Section -->
        <div class="relative overflow-hidden">
            <!-- Background decorations -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary-200/30 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 -left-40 w-96 h-96 bg-primary-300/20 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-warning-200/20 rounded-full blur-3xl"></div>
            </div>
            
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24 lg:pt-24 lg:pb-32">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    <!-- Text Content -->
                    <div class="slide-up">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary-100 dark:bg-primary-900/30 rounded-full mb-6">
                            <span class="w-2 h-2 bg-primary-500 rounded-full animate-pulse"></span>
                            <span class="text-sm font-medium text-primary-700 dark:text-primary-400">Gestion HSE Intelligente</span>
                        </div>
                        
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-secondary-900 dark:text-white leading-tight">
                            Gérez les <span class="text-primary-600">risques</span>.<br>
                            Suivez vos <span class="text-primary-600">incidents</span>.
                        </h1>
                        
                        <p class="mt-6 text-lg text-secondary-600 dark:text-secondary-300 max-w-xl">
                            Bienvenue sur la plateforme OCP Digital Safety, votre solution complète pour la gestion de la sécurité. 
                            Centralisez vos données, suivez vos indicateurs et prenez des décisions éclairées.
                        </p>
                        
                        <div class="mt-10 flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                                Commencer gratuitement
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>
                            <a href="#features" class="btn btn-outline btn-lg">
                                Découvrir les fonctionnalités
    </a>
</div>

                        <!-- Stats -->
                        <div class="mt-12 grid grid-cols-3 gap-8">
                            <div>
                                <p class="text-3xl font-bold text-secondary-900 dark:text-white">100+</p>
                                <p class="text-sm text-secondary-500 dark:text-secondary-400">Sites gérés</p>
                            </div>
                            <div>
                                <p class="text-3xl font-bold text-secondary-900 dark:text-white">500+</p>
                                <p class="text-sm text-secondary-500 dark:text-secondary-400">Utilisateurs actifs</p>
                            </div>
                            <div>
                                <p class="text-3xl font-bold text-secondary-900 dark:text-white">99.9%</p>
                                <p class="text-sm text-secondary-500 dark:text-secondary-400">Disponibilité</p>
                            </div>
                        </div>
                        </div>

                    <!-- Visual/Illustration -->
                    <div class="relative hidden lg:block">
                        <div class="floating">
                            <!-- Dashboard Preview Card -->
                            <div class="bg-white dark:bg-secondary-800 rounded-2xl shadow-elevated p-6 transform rotate-2">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-3 h-3 rounded-full bg-danger-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-warning-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-primary-400"></div>
                                </div>
                                <div class="space-y-3">
                                    <div class="h-4 bg-secondary-200 dark:bg-secondary-700 rounded w-3/4"></div>
                                    <div class="h-4 bg-secondary-100 dark:bg-secondary-700/50 rounded w-1/2"></div>
                                    <div class="grid grid-cols-2 gap-3 mt-4">
                                        <div class="h-20 bg-primary-100 dark:bg-primary-900/30 rounded-lg"></div>
                                        <div class="h-20 bg-warning-100 dark:bg-warning-900/30 rounded-lg"></div>
                                        <div class="h-20 bg-danger-100 dark:bg-danger-900/30 rounded-lg"></div>
                                        <div class="h-20 bg-info-100 dark:bg-info-900/30 rounded-lg"></div>
                                </div>
                                </div>
                                        </div>
                            
                            <!-- Floating Stats Cards -->
                            <div class="absolute -top-8 -left-8 bg-white dark:bg-secondary-800 rounded-xl shadow-card p-4 transform -rotate-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        </div>
                                    <div>
                                        <p class="text-xs text-secondary-500 dark:text-secondary-400">Conformité</p>
                                        <p class="text-lg font-bold text-secondary-900 dark:text-white">98.5%</p>
                                    </div>
                                </div>
                                        </div>
                            
                            <div class="absolute -bottom-4 -right-4 bg-white dark:bg-secondary-800 rounded-xl shadow-card p-4 transform rotate-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-danger-100 dark:bg-danger-900/30 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-danger-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        </div>
                                    <div>
                                        <p class="text-xs text-secondary-500 dark:text-secondary-400">Alertes actives</p>
                                        <p class="text-lg font-bold text-secondary-900 dark:text-white">3</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <section id="features" class="py-20 bg-white dark:bg-secondary-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl sm:text-4xl font-bold text-secondary-900 dark:text-white">
                        Tout ce dont vous avez besoin
                    </h2>
                    <p class="mt-4 text-lg text-secondary-600 dark:text-secondary-400 max-w-2xl mx-auto">
                        Une plateforme complète pour gérer tous les aspects de la sécurité et de l'hygiène au travail.
                    </p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="group p-6 bg-surface-100 dark:bg-secondary-700/50 rounded-2xl hover:shadow-elevated transition-all duration-300">
                        <div class="w-14 h-14 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-secondary-900 dark:text-white mb-2">Gestion des Risques</h3>
                        <p class="text-secondary-600 dark:text-secondary-400">
                            Identifiez, évaluez et suivez les risques avec des outils d'analyse avancés et des matrices de criticité.
                        </p>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="group p-6 bg-surface-100 dark:bg-secondary-700/50 rounded-2xl hover:shadow-elevated transition-all duration-300">
                        <div class="w-14 h-14 bg-danger-100 dark:bg-danger-900/30 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-danger-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-secondary-900 dark:text-white mb-2">Alertes Urgentes</h3>
                        <p class="text-secondary-600 dark:text-secondary-400">
                            Recevez des notifications en temps réel pour les situations d'urgence et coordonnez les interventions.
                        </p>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="group p-6 bg-surface-100 dark:bg-secondary-700/50 rounded-2xl hover:shadow-elevated transition-all duration-300">
                        <div class="w-14 h-14 bg-info-100 dark:bg-info-900/30 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-info-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-secondary-900 dark:text-white mb-2">Suivi des Incidents</h3>
                        <p class="text-secondary-600 dark:text-secondary-400">
                            Déclarez, analysez et gérez les incidents avec un workflow complet de résolution et de suivi.
                        </p>
                    </div>
                    
                    <!-- Feature 4 -->
                    <div class="group p-6 bg-surface-100 dark:bg-secondary-700/50 rounded-2xl hover:shadow-elevated transition-all duration-300">
                        <div class="w-14 h-14 bg-warning-100 dark:bg-warning-900/30 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-warning-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-secondary-900 dark:text-white mb-2">Tableaux de Bord</h3>
                        <p class="text-secondary-600 dark:text-secondary-400">
                            Visualisez vos KPIs en un coup d'œil avec des graphiques interactifs et des rapports automatisés.
                        </p>
                    </div>
                    
                    <!-- Feature 5 -->
                    <div class="group p-6 bg-surface-100 dark:bg-secondary-700/50 rounded-2xl hover:shadow-elevated transition-all duration-300">
                        <div class="w-14 h-14 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-secondary-900 dark:text-white mb-2">Gestion des Tâches</h3>
                        <p class="text-secondary-600 dark:text-secondary-400">
                            Assignez et suivez les tâches correctives avec des rappels automatiques et des délais.
                        </p>
                    </div>
                    
                    <!-- Feature 6 -->
                    <div class="group p-6 bg-surface-100 dark:bg-secondary-700/50 rounded-2xl hover:shadow-elevated transition-all duration-300">
                        <div class="w-14 h-14 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-secondary-900 dark:text-white mb-2">Documentation</h3>
                        <p class="text-secondary-600 dark:text-secondary-400">
                            Centralisez tous vos documents HSE, procédures et rapports dans un espace sécurisé.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-br from-primary-600 to-primary-700">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-6">
                    Prêt à améliorer la sécurité de vos sites ?
                </h2>
                <p class="text-lg text-primary-100 mb-10 max-w-2xl mx-auto">
                    Rejoignez les entreprises qui font confiance à Digital Safety pour protéger leurs équipes et leurs installations.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="btn btn-lg bg-white text-primary-700 hover:bg-primary-50">
                        Créer un compte gratuit
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-lg border-2 border-white text-white hover:bg-white/10">
                        Se connecter
                    </a>
        </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-secondary-900 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="Digital Safety" class="h-10 w-auto brightness-0 invert">
                        <span class="text-white font-semibold">Digital Safety</span>
                    </div>
                    <p class="text-secondary-400 text-sm">
                        &copy; {{ date('Y') }} OCP Group. Tous droits réservés.
                    </p>
            </div>
        </div>
        </footer>
    </div>
</body>
</html>
