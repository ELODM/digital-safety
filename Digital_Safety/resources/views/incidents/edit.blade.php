@extends('incidents.layout')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('incidents.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux incidents
        </a>
    </div>

    <x-card title="Modifier l'incident" subtitle="Mise à jour des informations">
        <form action="{{ route('incidents.update', $incident->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="type_incendie" label="Type d'incident" :value="$incident->type_incendie ?? $incident->lib" required />
                <x-input name="categorie" label="Catégorie" :value="$incident->categorie ?? ''" required />
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input type="datetime-local" name="date_heure" label="Date et heure" :value="$incident->date_heure" required />
                <x-input name="repondre_par" label="Déclaré par" :value="$incident->repondre_par ?? ''" required />
            </div>
            
            <div class="input-group">
                <label for="description" class="label">Description <span class="text-danger-500">*</span></label>
                <textarea id="description" name="description" rows="3" class="input" required>{{ $incident->description }}</textarea>
            </div>

            <x-select name="site_id" label="Site" required>
                <option value="">-- Choisir un site --</option>
                @foreach($sites ?? [] as $site)
                    <option value="{{ $site->id }}" {{ ($incident->site_id == $site->id) ? 'selected' : '' }}>
                        {{ $site->name ?? $site->nom }}
                    </option>
                @endforeach
            </x-select>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="action_prealable" label="Action préalable" :value="$incident->action_prealable ?? ''" />
                <x-select name="criticite" label="Criticité">
                    @foreach(['Minime' => 'Minime', 'Modérée' => 'Modérée', 'Élevée' => 'Élevée', 'Critique' => 'Critique'] as $value => $label)
                        <option value="{{ $value }}" {{ ($incident->criticite == $value) ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </x-select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="duree" label="Durée" :value="$incident->duree ?? ''" />
                <x-select name="severite" label="Sévérité">
                    @foreach(['Minime' => 'Minime', 'Modérée' => 'Modérée', 'Sévère' => 'Sévère', 'Critique' => 'Critique'] as $value => $label)
                        <option value="{{ $value }}" {{ ($incident->severite == $value) ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </x-select>
            </div>

            <div class="flex gap-3 pt-4">
                <a href="{{ route('incidents.index') }}" class="btn btn-secondary flex-1">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1">
                    <x-icon name="check-circle" class="w-4 h-4" />
                    Mettre à jour
                </button>
            </div>
        </form>
    </x-card>
</div>
@endsection
