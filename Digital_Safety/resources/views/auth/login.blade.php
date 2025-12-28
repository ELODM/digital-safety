<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Connexion - Digital Safety</title>
    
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
                        Gérez la sécurité de vos sites en toute simplicité
                    </h1>
                    <p class="text-lg text-white/80">
                        Accédez à votre tableau de bord pour suivre les risques, gérer les incidents et assurer la conformité HSE.
                    </p>
                    
                    <!-- Stats -->
                    <div class="mt-12 grid grid-cols-2 gap-6">
                        <div class="bg-white/10 backdrop-blur rounded-xl p-4">
                            <p class="text-3xl font-bold text-white">100+</p>
                            <p class="text-sm text-white/70">Sites actifs</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur rounded-xl p-4">
                            <p class="text-3xl font-bold text-white">24/7</p>
                            <p class="text-sm text-white/70">Surveillance</p>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <p class="text-sm text-white/60">
                    &copy; {{ date('Y') }} OCP Group. Tous droits réservés.
                </p>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="flex-1 flex items-center justify-center p-6 lg:p-12">
            <div class="w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center justify-center gap-3 mb-8">
                    <img src="{{ asset('logo.png') }}" alt="Digital Safety" class="h-12 w-auto">
                    <span class="text-2xl font-bold text-secondary-900">Digital Safety</span>
                </div>
                
                <!-- Header -->
                <div class="text-center lg:text-left mb-8">
                    <h2 class="text-2xl font-bold text-secondary-900">Bienvenue</h2>
                    <p class="text-secondary-600 mt-2">Connectez-vous à votre compte pour continuer</p>
                </div>
                
                <!-- Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    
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
                            autofocus
                            autocomplete="email"
                        >
                        @error('email')
                            <p class="text-sm text-danger-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Password -->
                    <div class="input-group">
                        <div class="flex items-center justify-between">
                            <label for="password" class="label">Mot de passe</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                                    Mot de passe oublié ?
                                </a>
                            @endif
                        </div>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="input @error('password') input-error @enderror" 
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                        >
                        @error('password')
                            <p class="text-sm text-danger-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember" 
                            class="w-4 h-4 rounded border-secondary-300 text-primary-600 focus:ring-primary-500"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label for="remember" class="ml-2 text-sm text-secondary-600">
                            Se souvenir de moi
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-full btn-lg">
                        Se connecter
                    </button>
                </form>
                
                <!-- Register Link -->
                <p class="mt-8 text-center text-sm text-secondary-600">
                    Vous n'avez pas de compte ?
                    <a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                        Créer un compte
                    </a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
