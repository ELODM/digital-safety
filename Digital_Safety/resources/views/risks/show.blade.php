@extends('risks.layout')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('risks.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux risques
        </a>
    </div>

    <x-card>
        @php
            $score = ($risk->gravity_index ?? 3) * ($risk->probability_index ?? 3);
            if ($score >= 15) {
                $niveau = 'Critique';
                $variant = 'danger';
            } elseif ($score >= 10) {
                $niveau = 'Élevée';
                $variant = 'warning';
            } elseif ($score >= 6) {
                $niveau = 'Modérée';
                $variant = 'warning';
            } else {
                $niveau = 'Faible';
                $variant = 'success';
            }
        @endphp

        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ $risk->type ?? $risk->lib }}</h1>
                <p class="text-secondary-500 dark:text-secondary-400 mt-1">Risque #{{ $risk->id }}</p>
            </div>
            <x-badge :variant="$variant" class="text-base">{{ $niveau }}</x-badge>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Catégorie</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $risk->category ?? 'Non spécifié' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Lieu</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $risk->location ?? 'Non spécifié' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Déclaré par</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $risk->raised_by ?? 'Non spécifié' }}</p>
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Indice de gravité</p>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="flex-1 h-2 bg-secondary-200 dark:bg-secondary-700 rounded-full overflow-hidden">
                            <div class="h-full bg-danger-500 rounded-full" style="width: {{ ($risk->gravity_index ?? 3) * 20 }}%"></div>
                        </div>
                        <span class="text-sm font-semibold text-secondary-900 dark:text-white">{{ $risk->gravity_index ?? 3 }}/5</span>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Indice de probabilité</p>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="flex-1 h-2 bg-secondary-200 dark:bg-secondary-700 rounded-full overflow-hidden">
                            <div class="h-full bg-warning-500 rounded-full" style="width: {{ ($risk->probability_index ?? 3) * 20 }}%"></div>
                        </div>
                        <span class="text-sm font-semibold text-secondary-900 dark:text-white">{{ $risk->probability_index ?? 3 }}/5</span>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Score de criticité</p>
                    <p class="text-2xl font-bold text-secondary-900 dark:text-white mt-1">{{ $score }}</p>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <p class="text-xs font-medium text-secondary-500 uppercase mb-2">Description</p>
            <div class="p-4 bg-secondary-50 dark:bg-secondary-800 rounded-lg">
                <p class="text-secondary-700 dark:text-secondary-300">{{ $risk->description ?? 'Aucune description' }}</p>
            </div>
        </div>

        <div class="text-sm text-secondary-500 mb-6">
            Créé le {{ $risk->created_at->format('d/m/Y à H:i') }}
        </div>

        <div class="flex gap-3">
            <a href="{{ route('risks.edit', $risk->id) }}" class="btn btn-primary flex-1">
                <x-icon name="pencil" class="w-4 h-4" />
                Modifier
            </a>
            <form action="{{ route('risks.destroy', $risk->id) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-full" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce risque ?')">
                    <x-icon name="trash" class="w-4 h-4" />
                    Supprimer
                </button>
            </form>
        </div>
    </x-card>
</div>
@endsection

