<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Inscription - Digital Safety</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite('resources/css/app.css')
    
    <style>
        .auth-gradient {
            background: linear-gradient(135deg, #1A7F2E 0%, #36A552 50%, #4ade80 100%);
        }
    </style>
</head>
<body class="h-full font-sans antialiased bg-surface-100">
    <div class="min-h-full flex">
        <!-- Left Side - Branding -->
        <div class="hidden lg:flex lg:w-1/2 auth-gradient relative overflow-hidden">
            <!-- Decorative circles -->
            <div class="absolute -top-20 -left-20 w-80 h-80 bg-white/10 rounded-full"></div>
            <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-white/10 rounded-full"></div>
            <div class="absolute top-1/2 left-1/4 w-64 h-64 bg-white/5 rounded-full"></div>
            
            <div class="relative z-10 flex flex-col justify-between p-12 w-full">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="Digital Safety" class="h-12 w-auto brightness-0 invert">
                    <span class="text-2xl font-bold text-white">Digital Safety</span>
                </div>
                
                <!-- Content -->
                <div class="max-w-md">
                    <h1 class="text-4xl font-bold text-white leading-tight mb-6">
                        Rejoignez la plateforme HSE de référence
                    </h1>
                    <p class="text-lg text-white/80">
                        Créez votre compte pour accéder à tous les outils de gestion de la sécurité et de la conformité.
                    </p>
                    
                    <!-- Benefits -->
                    <div class="mt-12 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-white/90">Suivi des risques en temps réel</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-white/90">Gestion des incidents simplifiée</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-white/90">Rapports et analyses automatisés</span>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <p class="text-sm text-white/60">
                    &copy; {{ date('Y') }} OCP Group. Tous droits réservés.
                </p>
            </div>
        </div>
        
        <!-- Right Side - Register Form -->
        <div class="flex-1 flex items-center justify-center p-6 lg:p-12">
            <div class="w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center justify-center gap-3 mb-8">
                    <img src="{{ asset('logo.png') }}" alt="Digital Safety" class="h-12 w-auto">
                    <span class="text-2xl font-bold text-secondary-900">Digital Safety</span>
                </div>
                
                <!-- Header -->
                <div class="text-center lg:text-left mb-8">
                    <h2 class="text-2xl font-bold text-secondary-900">Créer un compte</h2>
                    <p class="text-secondary-600 mt-2">Remplissez le formulaire pour commencer</p>
                </div>
                
                <!-- Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    
                    <!-- Role par défaut (User) -->
                    <input type="hidden" name="role" value="U">
                    
                    <!-- Name -->
                    <div class="input-group">
                        <label for="name" class="label">Nom complet</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            class="input @error('name') input-error @enderror" 
                            placeholder="Votre nom"
                            required 
                            autofocus
                            autocomplete="name"
                        >
                        @error('name')
                            <p class="text-sm text-danger-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Email -->
                    <div class="input-group">
                        <label for="email" class="label">Adresse email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="input @error('email') input-error @enderror" 
                            placeholder="vous@exemple.com"
                            required
                            autocomplete="email"
                        >
                        @error('email')
                            <p class="text-sm text-danger-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Password -->
                    <div class="input-group">
                        <label for="password" class="label">Mot de passe</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="input @error('password') input-error @enderror" 
                            placeholder="••••••••"
                            required
                            autocomplete="new-password"
                        >
                        @error('password')
                            <p class="text-sm text-danger-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Confirm Password -->
                    <div class="input-group">
                        <label for="password_confirmation" class="label">Confirmer le mot de passe</label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="input" 
                            placeholder="••••••••"
                            required
                            autocomplete="new-password"
                        >
                    </div>
                    
                    <!-- Terms -->
                    <div class="flex items-start">
                        <input 
                            type="checkbox" 
                            id="terms" 
                            name="terms" 
                            class="mt-1 w-4 h-4 rounded border-secondary-300 text-primary-600 focus:ring-primary-500"
                            required
                        >
                        <label for="terms" class="ml-2 text-sm text-secondary-600">
                            J'accepte les <a href="#" class="text-primary-600 hover:underline">conditions d'utilisation</a> et la <a href="#" class="text-primary-600 hover:underline">politique de confidentialité</a>
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-full btn-lg">
                        Créer mon compte
                    </button>
                </form>
                
                <!-- Login Link -->
                <p class="mt-8 text-center text-sm text-secondary-600">
                    Vous avez déjà un compte ?
                    <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                        Se connecter
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
