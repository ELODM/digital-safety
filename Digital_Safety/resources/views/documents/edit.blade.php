@extends('documents.layout')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Modifier un document</h1>
    <a href="{{ route('documents.index') }}" class="flex items-center gap-2 text-white bg-blue-700 px-4 py-2 rounded-full">
        ← Retour
    </a>
</div>

<form action="{{ route('documents.update', $document->id) }}" method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow-md grid grid-cols-1 md:grid-cols-2 gap-6">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-medium text-gray-700">Nom du document</label>
        <input type="text" name="titre" value="{{ $document->titre }}" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Catégorie</label>
        <select name="categorie" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            <option value="Plan" {{ $document->categorie == 'Plan' ? 'selected' : '' }}>Plan</option>
            <option value="Audit" {{ $document->categorie == 'Audit' ? 'selected' : '' }}>Audit</option>
            <option value="Consigne" {{ $document->categorie == 'Consigne' ? 'selected' : '' }}>Consigne</option>
            <option value="Rapport" {{ $document->categorie == 'Rapport' ? 'selected' : '' }}>Rapport</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Site concerné</label>
        <select name="site_id" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @foreach ($sites as $site)
                <option value="{{ $site->id }}" {{ $site->id == $document->site_id ? 'selected' : '' }}>{{ $site->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Date d'émission</label>
        <input type="date" name="date_emission" value="{{ $document->date_emission }}" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Version</label>
        <input type="text" name="version" value="{{ $document->version }}" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Statut</label>
        <select name="statut" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
            <option value="Actif" {{ $document->statut == 'Actif' ? 'selected' : '' }}>Actif</option>
            <option value="Expiré" {{ $document->statut == 'Expiré' ? 'selected' : '' }}>Expiré</option>
        </select>
    </div>

    <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" rows="3" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ $document->description }}</textarea>
    </div>

    <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700">Auteur ou responsable</label>
        <input type="text" name="auteur" value="{{ $document->auteur }}" class="mt-1 w-full border-gray-300 rounded-md shadow-sm">
    </div>

    <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700">Fichier actuel</label>
        <a href="{{ asset('storage/' . $document->fichier) }}" class="text-blue-600 underline" target="_blank">Télécharger</a>
        <input type="file" name="fichier" class="mt-2 w-full border-gray-300 rounded-md shadow-sm">
    </div>

    <div class="col-span-2 flex justify-center">
        <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg hover:bg-blue-700">
            Mettre à jour
        </button>
    </div>
</form>

@endsection
