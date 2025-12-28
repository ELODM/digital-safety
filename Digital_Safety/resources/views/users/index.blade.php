@extends('users.layout')

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">Utilisateurs</h1>
            <p class="text-secondary-500 dark:text-secondary-400 mt-1">Gérez les utilisateurs de votre organisation</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="w-4 h-4" />
            Ajouter un utilisateur
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Formulaire d'ajout --}}
        <div class="lg:col-span-1">
            <x-card title="Nouvel utilisateur" subtitle="Créer un nouveau compte">
                <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <x-input name="name" label="Nom complet" placeholder="Jean Dupont" required />
                    
                    <x-input type="email" name="email" label="Email" placeholder="jean@exemple.com" required />
                    
                    <x-input name="employee_id" label="ID Employé" placeholder="EMP-001" />
                    
                    <x-input name="job_title" label="Fonction" placeholder="Technicien HSE" />
                    
                    <x-input type="password" name="password" label="Mot de passe" placeholder="••••••••" />
                    
                    <x-select name="department" label="Département" :options="['Production' => 'Production', 'Management' => 'Management', 'HSE' => 'HSE']" />
                    
                    <x-select name="account_status" label="Statut du compte" :options="['active' => 'Actif', 'suspended' => 'Suspendu']" />
                    
                    <div class="flex gap-3 pt-2">
                        <button type="reset" class="btn btn-secondary flex-1">Annuler</button>
                        <button type="submit" class="btn btn-primary flex-1">Créer</button>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- Liste des utilisateurs --}}
        <div class="lg:col-span-2">
            <x-card title="Liste des utilisateurs" :padding="false">
                {{-- Search --}}
                <div class="p-4 border-b border-secondary-200 dark:border-secondary-700">
                    <div class="relative">
                        <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary-400" />
                        <input type="text" placeholder="Rechercher un utilisateur..." class="input pl-10 text-sm">
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center">
                                                <span class="text-sm font-semibold text-primary-600 dark:text-primary-400">
                                                    {{ substr($user->name, 0, 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <p class="font-medium text-secondary-900 dark:text-white">{{ $user->name }}</p>
                                                <p class="text-xs text-secondary-500 dark:text-secondary-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <x-badge variant="secondary">{{ $user->role ?? 'User' }}</x-badge>
                                    </td>
                                    <td>
                                        <x-badge :variant="$user->status === 'active' ? 'success' : 'warning'">
                                            {{ ucfirst($user->status ?? 'active') }}
                                        </x-badge>
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-center gap-1">
                                            <a href="{{ route('users.show', $user->id) }}" class="p-1.5 text-secondary-500 hover:text-primary-600 transition-colors" title="Voir">
                                                <x-icon name="eye" class="w-4 h-4" />
                                            </a>
                                            <a href="{{ route('users.edit', $user->id) }}" class="p-1.5 text-secondary-500 hover:text-primary-600 transition-colors" title="Modifier">
                                                <x-icon name="pencil" class="w-4 h-4" />
                                            </a>
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr ?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-secondary-500 hover:text-danger-600 transition-colors" title="Supprimer">
                                                    <x-icon name="trash" class="w-4 h-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8">
                                        <x-empty-state 
                                            title="Aucun utilisateur" 
                                            description="Commencez par ajouter un utilisateur"
                                            icon="users"
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>
</div>
@endsection
