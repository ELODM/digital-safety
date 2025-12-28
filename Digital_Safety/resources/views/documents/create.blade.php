@extends('documents.layout')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-4 bg-white shadow-md rounded-md">
    <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">Ajout d'un document</h2>

    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Nom du document -->
        <div class="mb-4">
            <label for="titre" class="block text-sm font-medium text-gray-700">Nom du document</label>
            <input type="text" name="titre" id="titre" placeholder="Nom du document"
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <!-- Catégorie et Site concerné -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="categorie" class="block text-sm font-medium text-gray-700">Catégorie</label>
                <select name="categorie" id="categorie"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="Plan">Plan</option>
                    <option value="Audit">Audit</option>
                    <option value="Consigne">Consigne</option>
                    <option value="Rapport">Rapport</option>
                </select>
            </div>

            <div>
                <label for="site_id" class="block text-sm font-medium text-gray-700">Site concerné</label>
                <select name="site_id" id="site_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" rows="2"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                      placeholder="Ajouter une description…"></textarea>
        </div>

        <!-- Date d’émission -->
        <div class="mb-4">
            <label for="date_emission" class="block text-sm font-medium text-gray-700">Date d’émission</label>
            <input type="date" name="date_emission" id="date_emission"
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
        </div>

        <!-- Document (fichier) & Version -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="document" class="block text-sm font-medium text-gray-700">Document (fichier)</label>
                <input type="file" name="document" id="document"
                       class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:outline-none focus:ring focus:ring-blue-300 focus:border-blue-500 sm:text-sm">
            </div>
            <div>
                <label for="version" class="block text-sm font-medium text-gray-700">Version</label>
                <input type="text" name="version" id="version" placeholder="ex: 1.0"
                       class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
        </div>

        <!-- Statut & Auteur -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label for="statut" class="block text-sm font-medium text-gray-700">Statut</label>
                <select name="statut" id="statut"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="Actif">Actif</option>
                    <option value="Expiré">Expiré</option>
                </select>
            </div>

            <div>
                <label for="auteur" class="block text-sm font-medium text-gray-700">Auteur ou responsable</label>
                <input type="text" name="auteur" id="auteur" placeholder="Nom du responsable"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-center">
        <button type="submit"
        class="px-4 py-1 text-sm text-white bg-blue-600 hover:bg-blue-700 rounded shadow">
    Enregistrer
</button>

        </div>
    </form>
</div>
@endsection
