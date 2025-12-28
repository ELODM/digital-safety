@extends('risks.layout')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('risks.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux risques
        </a>
    </div>

    <x-card title="Créer un risque" subtitle="Déclarer un nouveau risque">
        <form action="{{ route('risks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="type" label="Type de risque" placeholder="Ex: Chimique" required />
                <x-input name="category" label="Catégorie" placeholder="Ex: Sécurité" required />
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="location" label="Lieu" placeholder="Zone ou localisation" />
                <x-input name="raised_by" label="Déclaré par" placeholder="Nom du déclarant" required />
            </div>
            
            <div class="input-group">
                <label for="description" class="label">Description</label>
                <textarea id="description" name="description" rows="3" class="input" placeholder="Décrivez le risque identifié..."></textarea>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="label">Indice de gravité (1-5)</label>
                    <input type="number" name="gravity_index" min="1" max="5" value="3" class="input" required>
                </div>
                <div>
                    <label class="label">Indice de probabilité (1-5)</label>
                    <input type="number" name="probability_index" min="1" max="5" value="3" class="input" required>
                </div>
            </div>

            <div class="input-group">
                <label class="label">Pièce jointe</label>
                <input type="file" name="attachment" accept="image/*,video/*" 
                       class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            </div>

            <div class="flex gap-3 pt-4">
                <a href="{{ route('risks.index') }}" class="btn btn-secondary flex-1">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1">
                    <x-icon name="plus" class="w-4 h-4" />
                    Créer le risque
                </button>
            </div>
        </form>
    </x-card>
</div>
@endsection
