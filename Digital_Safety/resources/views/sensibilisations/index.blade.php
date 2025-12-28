@extends('sensibilisations.layout')

@section('content')
<div class="max-w-7xl mx-auto py-6 px-4 text-sm"> {{-- 🔽 text-sm pour tout --}}
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-semibold">Sensibilisations</h1> {{-- 🔽 taille réduite --}}
        <a href="{{ route('sensibilisations.create') }}" class="bg-blue-600 text-white px-3 py-1.5 rounded text-sm hover:bg-blue-700">
            Ajouter une sensibilisation
        </a>
    </div>

    {{-- 🔎 Barre de recherche et filtres --}}
    <div class="flex flex-wrap gap-3 mb-5">
        <input type="text" placeholder="Recherche..." class="border rounded px-2 py-1 text-sm w-52" />
        <select class="border rounded px-2 py-1 text-sm w-52">
            <option value="">Catégorie de risque</option>
            <option value="Sécurité">Sécurité</option>
            <option value="Environnement">Environnement</option>
        </select>
        <select class="border rounded px-2 py-1 text-sm w-52">
            <option value="">Rôle du personnel</option>
            <option value="Opérateur">Opérateur</option>
            <option value="Responsable">Responsable</option>
            <option value="Visiteur">Visiteur</option>
        </select>
    </div>

    {{-- 🧾 Grille des sensibilisations --}}
    @if($sensibilisations->count() > 0)
    <!-- <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($sensibilisations as $item)
        <div class="bg-white border rounded-lg shadow p-3 text-center">
            <div class="mb-2">
                <img src="{{ asset('images/icons/' . ($item->type_contenu == 'Vidéo' ? 'video.png' : 'document.png')) }}" alt="icon" class="w-10 h-10 mx-auto">
            </div>
            <h2 class="text-base font-semibold mb-1">{{ $item->titre }}</h2>
            <p class="text-gray-600 text-xs mb-1">{{ $item->type_contenu }}</p>

            @php
                $roles = is_array($item->roles_cibles) ? $item->roles_cibles : json_decode($item->roles_cibles, true);
            @endphp
            <p class="text-xs text-gray-700 mb-2">Pour {{ is_array($roles) ? implode(', ', $roles) : '' }}</p>

            <span class="inline-block bg-yellow-400 text-xs font-medium text-black px-2 py-0.5 rounded">
                {{ $item->categorie }}
            </span>
        </div>
        @endforeach
    </div> -->

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach($sensibilisations as $item)
        <div class="bg-white rounded shadow p-4 text-center">
            {{-- Icône selon le type --}}
            @if($item->type === 'video')
                <img src="{{ asset('icons/video.png') }}" alt="Vidéo" class="mx-auto h-16">
            @else
                <img src="{{ asset('icons/document.png') }}" alt="Document" class="mx-auto h-16">
            @endif

            <h3 class="mt-2 font-bold text-lg">{{ $item->titre }}</h3>
            <p class="text-sm text-gray-600">{{ ucfirst($item->type) }}</p>

            <p class="mt-1 text-sm text-gray-700">Pour :
                <span class="font-semibold">{{ $item->role }}</span>
            </p>
            <p class="text-sm text-gray-500">{{ $item->categorie }}</p>

            {{-- Lien vers le fichier --}}
            <a href="{{ asset('storage/' . $item->fichier) }}" target="_blank"
               class="inline-block mt-3 bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                📂 Voir {{ $item->type === 'video' ? 'la vidéo' : 'le document' }}
            </a>
        </div>
    @endforeach
</div>

    @else
    <p class="text-gray-500 text-sm">Aucune sensibilisation enregistrée.</p>
    @endif
</div>
@endsection
