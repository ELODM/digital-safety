@extends('incidents.layout')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('incidents.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux incidents
        </a>
    </div>

    <x-card title="Créer un incident" subtitle="Déclarer un nouvel incident">
        <form action="{{ route('incidents.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="type_incendie" label="Type d'incident" placeholder="Ex: Électrique" required />
                <x-input name="categorie" label="Catégorie" placeholder="Ex: Sécurité" required />
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input type="datetime-local" name="date_heure" label="Date et heure" required />
                <x-input name="repondre_par" label="Déclaré par" placeholder="Nom du déclarant" required />
            </div>
            
            <div class="input-group">
                <label for="description" class="label">Description <span class="text-danger-500">*</span></label>
                <textarea id="description" name="description" rows="3" class="input" required placeholder="Décrivez l'incident..."></textarea>
            </div>

            <x-select name="site_id" label="Site" required>
                <option value="">-- Choisir un site --</option>
                @foreach($sites ?? [] as $site)
                    <option value="{{ $site->id }}">{{ $site->name ?? $site->nom }}</option>
                @endforeach
            </x-select>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="action_prealable" label="Action préalable" placeholder="Actions immédiates prises" />
                <x-select name="criticite" label="Criticité" :options="['Minime' => 'Minime', 'Modérée' => 'Modérée', 'Élevée' => 'Élevée', 'Critique' => 'Critique']" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="duree" label="Durée" placeholder="Ex: 5 mn, 10 mn" />
                <x-select name="severite" label="Sévérité" :options="['Minime' => 'Minime', 'Modérée' => 'Modérée', 'Sévère' => 'Sévère', 'Critique' => 'Critique']" />
            </div>

            <div class="flex gap-3 pt-4">
                <a href="{{ route('incidents.index') }}" class="btn btn-secondary flex-1">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1">
                    <x-icon name="plus" class="w-4 h-4" />
                    Créer l'incident
                </button>
            </div>
        </form>
    </x-card>
</div>
@endsection
