@extends('sensibilisations.layout')


@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-xl font-bold mb-4 text-center">Ajouter une sensibilisation</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sensibilisations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
        @csrf

        <div>
            <label for="titre" class="block font-medium">Titre</label>
            <input type="text" name="titre" id="titre" class="w-full border rounded px-3 py-1 text-sm" value="{{ old('titre') }}">
        </div>

        <div>
            <label for="description" class="block font-medium">Description</label>
            <textarea name="description" id="description" rows="3" class="w-full border rounded px-3 py-1 text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="type_contenu" class="block font-medium">Type de contenu</label>
            <select name="type_contenu" id="type_contenu" class="w-full border rounded px-3 py-1 text-sm">
                <option value="">Sélectionner</option>
                <option value="Document" {{ old('type_contenu') == 'Document' ? 'selected' : '' }}>Document</option>
                <option value="Vidéo" {{ old('type_contenu') == 'Vidéo' ? 'selected' : '' }}>Vidéo</option>
            </select>
        </div>

        <div>
            <label for="categorie" class="block font-medium">Catégorie</label>
            <select name="categorie" id="categorie" class="w-full border rounded px-3 py-1 text-sm">
                <option value="">Sélectionner</option>
                <option value="Sécurité" {{ old('categorie') == 'Sécurité' ? 'selected' : '' }}>Sécurité</option>
                <option value="Environnement" {{ old('categorie') == 'Environnement' ? 'selected' : '' }}>Environnement</option>
            </select>
        </div>

        <div>
            <label for="roles" class="block font-medium">Rôles ciblés</label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                @php
                    $rolesDisponibles = ['Opérateur', 'Responsable', 'Visiteur'];
                @endphp
                @foreach ($rolesDisponibles as $role)
                    <label class="inline-flex items-center space-x-2">
                        <input type="checkbox" name="roles[]" value="{{ $role }}" class="rounded border-gray-300" {{ in_array($role, old('roles', [])) ? 'checked' : '' }}>
                        <span>{{ $role }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label for="fichier" class="block font-medium">Fichier à uploader</label>
            <input type="file" name="fichier" id="fichier" class="text-sm">
        </div>

        <div>
            <label for="norme_iso" class="block font-medium">Norme ISO (optionnel)</label>
            <input type="text" name="norme_iso" id="norme_iso" class="w-full border rounded px-3 py-1 text-sm" value="{{ old('norme_iso') }}">
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 rounded text-sm">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
