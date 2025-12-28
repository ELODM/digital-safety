@extends('risks.layout')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('risks.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux risques
        </a>
    </div>

    <x-card title="Modifier le risque" subtitle="Mise à jour des informations">
        <form action="{{ route('risks.update', $risk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="type" label="Type de risque" placeholder="Ex: Chimique" :value="$risk->type ?? $risk->lib" required />
                <x-input name="category" label="Catégorie" placeholder="Ex: Sécurité" :value="$risk->category ?? ''" />
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="location" label="Lieu" placeholder="Zone ou localisation" :value="$risk->location ?? ''" />
                <x-input name="raised_by" label="Déclaré par" placeholder="Nom du déclarant" :value="$risk->raised_by ?? ''" />
            </div>
            
            <div class="input-group">
                <label for="description" class="label">Description</label>
                <textarea id="description" name="description" rows="3" class="input" placeholder="Décrivez le risque...">{{ $risk->description }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="label">Indice de gravité (1-5)</label>
                    <input type="number" name="gravity_index" min="1" max="5" value="{{ $risk->gravity_index ?? 3 }}" class="input" required>
                </div>
                <div>
                    <label class="label">Indice de probabilité (1-5)</label>
                    <input type="number" name="probability_index" min="1" max="5" value="{{ $risk->probability_index ?? 3 }}" class="input" required>
                </div>
            </div>

            <x-select name="projet_id" label="Projet associé">
                <option value="">-- Choisir un projet --</option>
                @foreach($projets ?? [] as $projet)
                    <option value="{{ $projet->id }}" {{ ($risk->projet_id == $projet->id) ? 'selected' : '' }}>
                        {{ $projet->name ?? $projet->title }}
                    </option>
                @endforeach
            </x-select>

            <div class="input-group">
                <label class="label">Pièce jointe</label>
                <input type="file" name="attachment" accept="image/*,video/*" 
                       class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                @if($risk->attachment)
                    <p class="mt-2 text-sm text-secondary-500">Fichier actuel : {{ basename($risk->attachment) }}</p>
                @endif
            </div>

            <div class="flex gap-3 pt-4">
                <a href="{{ route('risks.index') }}" class="btn btn-secondary flex-1">Annuler</a>
                <button type="submit" class="btn btn-primary flex-1">
                    <x-icon name="check-circle" class="w-4 h-4" />
                    Mettre à jour
                </button>
            </div>
        </form>
    </x-card>
</div>
@endsection
