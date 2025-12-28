@extends('incidents.layout')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('incidents.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux incidents
        </a>
    </div>

    <x-card>
        @php
            $severityVariant = match(strtolower($incident->severite ?? '')) {
                'critique', 'sévère' => 'danger',
                'modérée', 'élevée' => 'warning',
                default => 'success'
            };
        @endphp

        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ $incident->type_incendie ?? $incident->lib }}</h1>
                <p class="text-secondary-500 dark:text-secondary-400 mt-1">Incident #{{ $incident->id }}</p>
            </div>
            <x-badge :variant="$severityVariant" class="text-base">{{ $incident->severite ?? 'Non défini' }}</x-badge>
                        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Catégorie</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $incident->categorie ?? 'Non spécifié' }}</p>
            </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Site</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $incident->site->nom ?? $incident->site->name ?? 'Non spécifié' }}</p>
                        </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Date et heure</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">
                        @if($incident->date_heure)
                            {{ \Carbon\Carbon::parse($incident->date_heure)->format('d/m/Y à H:i') }}
                        @else
                            Non spécifié
                        @endif
                    </p>
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Déclaré par</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $incident->repondre_par ?? 'Non spécifié' }}</p>
                        </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Criticité</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $incident->criticite ?? 'Non spécifié' }}</p>
                        </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Durée</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $incident->duree ?? 'Non spécifié' }}</p>
                        </div>
                    </div>
                    </div>

        @if($incident->action_prealable)
            <div class="mb-6">
                <p class="text-xs font-medium text-secondary-500 uppercase mb-2">Action préalable</p>
                <div class="p-4 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                    <p class="text-primary-700 dark:text-primary-400">{{ $incident->action_prealable }}</p>
                </div>
            </div>
        @endif

        <div class="mb-6">
            <p class="text-xs font-medium text-secondary-500 uppercase mb-2">Description</p>
            <div class="p-4 bg-secondary-50 dark:bg-secondary-800 rounded-lg">
                <p class="text-secondary-700 dark:text-secondary-300">{{ $incident->description ?? 'Aucune description' }}</p>
            </div>
            </div>

        <div class="text-sm text-secondary-500 mb-6">
            Créé le {{ $incident->created_at->format('d/m/Y à H:i') }}
    </div>

        <div class="flex gap-3">
            <a href="{{ route('incidents.edit', $incident->id) }}" class="btn btn-primary flex-1">
                <x-icon name="pencil" class="w-4 h-4" />
                Modifier
            </a>
            <form action="{{ route('incidents.destroy', $incident->id) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-full" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet incident ?')">
                    <x-icon name="trash" class="w-4 h-4" />
                    Supprimer
                </button>
            </form>
        </div>
    </x-card>
</div>
@endsection
