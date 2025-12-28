@extends('emergencies.layout')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('emergencies.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux urgences
        </a>
    </div>

    <x-card title="Modifier l'urgence" subtitle="Mise à jour des informations">
        <form action="{{ route('emergencies.update', $emergency->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <x-input name="title" label="Titre" :value="$emergency->title ?? ''" placeholder="Titre de l'urgence" />
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-select name="type" label="Type" required>
                    @foreach(['Fuite' => 'Fuite', 'Incendie' => 'Incendie', 'Gaz' => 'Fuite de gaz', 'Autre' => 'Autre'] as $value => $label)
                        <option value="{{ $value }}" {{ ($emergency->type == $value) ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </x-select>
                
                <x-input name="site" label="Site" :value="$emergency->site" placeholder="Localisation" required />
            </div>
            
            <div class="input-group">
                <label for="description" class="label">Description</label>
                <textarea id="description" name="description" rows="3" class="input" placeholder="Décrivez la situation d'urgence...">{{ $emergency->description }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-select name="severity" label="Sévérité" required>
                    @foreach(['Minor' => 'Mineure', 'Major' => 'Majeure', 'Critical' => 'Critique'] as $value => $label)
                        <option value="{{ $value }}" {{ ($emergency->severity == $value) ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </x-select>
                
                <x-input type="datetime-local" name="date_time" label="Date et heure" :value="$emergency->date_time ? \Carbon\Carbon::parse($emergency->date_time)->format('Y-m-d\TH:i') : ''" required />
            </div>

            <x-input name="reported_by" label="Déclaré par" :value="$emergency->reported_by" placeholder="Nom du déclarant" required />

            <div class="flex gap-3 pt-4">
                <a href="{{ route('emergencies.index') }}" class="btn btn-secondary flex-1">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1">
                    <x-icon name="check-circle" class="w-4 h-4" />
                    Mettre à jour
                </button>
            </div>
        </form>
    </x-card>
</div>
@endsection
