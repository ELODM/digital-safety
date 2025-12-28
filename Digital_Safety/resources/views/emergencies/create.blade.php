@extends('emergencies.layout')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('emergencies.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux urgences
        </a>
    </div>

    <x-card title="Créer une urgence" subtitle="Déclarer un nouveau cas d'urgence">
        <form action="{{ route('emergencies.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <x-input name="title" label="Titre" placeholder="Titre de l'urgence" required />
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="type" label="Type" placeholder="Ex: Incendie, Accident..." required />
                <x-input name="site" label="Site" placeholder="Localisation" required />
            </div>
            
            <div class="input-group">
                <label for="description" class="label">Description <span class="text-danger-500">*</span></label>
                <textarea id="description" name="description" rows="3" class="input" required placeholder="Décrivez la situation d'urgence..."></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-select name="severity" label="Sévérité" :options="['Minor' => 'Mineure', 'Major' => 'Majeure', 'Critical' => 'Critique']" required />
                <x-input type="datetime-local" name="date_time" label="Date et heure" required />
            </div>

            <x-input name="reported_by" label="Déclaré par" placeholder="Nom du déclarant" required />

            <x-select name="projet_id" label="Projet associé">
                <option value="">-- Choisir un projet --</option>
                @foreach($projets ?? [] as $projet)
                    <option value="{{ $projet->id }}">{{ $projet->name ?? $projet->title }}</option>
                @endforeach
            </x-select>

            <div class="flex gap-3 pt-4">
                <a href="{{ route('emergencies.index') }}" class="btn btn-secondary flex-1">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1">
                    <x-icon name="plus" class="w-4 h-4" />
                    Créer l'urgence
                </button>
            </div>
        </form>
    </x-card>
</div>
@endsection
