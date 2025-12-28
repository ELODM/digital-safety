@extends('projets.layout')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">Gestion des Projets HSE</h1>
            <p class="text-secondary-500 dark:text-secondary-400 mt-1">Créez et gérez vos projets de sécurité</p>
        </div>
        <a href="{{ route('projets.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="w-4 h-4" />
            Nouveau projet
        </a>
    </div>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    @if ($errors->any())
        <x-alert type="danger">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        {{-- COLONNE 1 : Liste des projets --}}
        <x-card title="Projets" :padding="false">
            <div class="overflow-x-auto max-h-96 scrollbar-thin">
                <table class="table">
                    <thead class="sticky top-0 bg-secondary-50 dark:bg-secondary-800">
                        <tr>
                            <th>Titre</th>
                            <th>Date début</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projets as $projet)
                        <tr class="cursor-pointer hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors"
                            onclick="window.location.href='{{ route('projets.index', ['selected' => $projet->id]) }}'">
                            <td class="font-medium text-secondary-900 dark:text-white">{{ $projet->title }}</td>
                            <td class="text-secondary-500">{{ $projet->start_date }}</td>
                            <td>
                                @php
                                    $statusVariant = match(strtolower($projet->status ?? '')) {
                                        'completed', 'terminé' => 'success',
                                        'ongoing', 'en cours' => 'warning',
                                        default => 'info'
                                    };
                                @endphp
                                <x-badge :variant="$statusVariant">{{ $projet->status }}</x-badge>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        {{-- COLONNE 2 : Formulaire --}}
        <x-card title="Nouveau Projet" subtitle="Créer un projet HSE">
            <form action="{{ route('projets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <x-input name="title" label="Titre du projet" placeholder="Titre du projet" required />
                
                <x-input type="date" name="start_date" label="Date de début" required />

                <x-select name="site_id" label="Site" required>
                    <option value="">-- Sélectionner un site --</option>
                    @foreach ($sites as $site)
                        <option value="{{ $site->id }}">{{ $site->name ?? $site->nom }}</option>
                    @endforeach
                </x-select>

                <x-select name="emergency_id" label="Urgence liée">
                    <option value="">-- Lier à une urgence --</option>
                    @foreach($emergencies ?? [] as $emergency)
                        <option value="{{ $emergency->id }}">
                            {{ $emergency->type }} | {{ $emergency->date_time }}
                        </option>
                    @endforeach
                </x-select>

                <x-select name="status" label="Statut" :options="['Planned' => 'Planifié', 'Ongoing' => 'En cours', 'Completed' => 'Terminé']" />

                <x-select name="responsible_id" label="Responsable" required>
                    <option value="">-- Sélectionner un responsable --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </x-select>

                <div class="input-group">
                    <label for="description" class="label">Objectif / Description</label>
                    <textarea id="description" name="description" rows="3" class="input" placeholder="Décrivez l'objectif du projet..."></textarea>
                </div>

                <div class="input-group">
                    <label class="label">Document</label>
                    <input type="file" name="document" 
                           class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                    <p class="text-xs text-secondary-400 mt-1">Formats acceptés: PDF, DOC, DOCX</p>
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    <x-icon name="plus" class="w-4 h-4" />
                    Créer le projet
                </button>
            </form>
        </x-card>

        {{-- COLONNE 3 : Détails du projet sélectionné --}}
        <x-card title="Détails du projet">
            @isset($selected)
                <div class="space-y-4">
                    <div>
                        <h3 class="text-xl font-bold text-secondary-900 dark:text-white">{{ $selected->title }}</h3>
                        <x-badge :variant="$selected->status === 'Completed' ? 'success' : ($selected->status === 'Ongoing' ? 'warning' : 'info')">
                            {{ $selected->status }}
                        </x-badge>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-secondary-500 uppercase text-xs font-medium">Site</p>
                            <p class="font-medium text-secondary-900 dark:text-white">{{ $selected->site->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-secondary-500 uppercase text-xs font-medium">Date de début</p>
                            <p class="font-medium text-secondary-900 dark:text-white">{{ \Carbon\Carbon::parse($selected->start_date)->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-secondary-500 uppercase text-xs font-medium">Objectif</p>
                            <p class="font-medium text-secondary-900 dark:text-white">{{ $selected->description ?? 'Non spécifié' }}</p>
                        </div>
                        <div>
                            <p class="text-secondary-500 uppercase text-xs font-medium">Responsable</p>
                            <p class="font-medium text-secondary-900 dark:text-white">{{ $selected->responsible->name ?? 'N/A' }}</p>
                        </div>
                    </div>

                    @if($selected->document)
                        <a href="{{ asset('storage/' . $selected->document) }}" class="btn btn-secondary w-full" download>
                            <x-icon name="download" class="w-4 h-4" />
                            Télécharger le rapport
                        </a>
                    @endif

                    <div class="flex gap-2 pt-4">
                        <a href="{{ route('projets.edit', $selected->id) }}" class="btn btn-secondary flex-1">
                            <x-icon name="pencil" class="w-4 h-4" />
                            Modifier
                        </a>
                        <form action="{{ route('projets.destroy', $selected->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-full" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?')">
                                <x-icon name="trash" class="w-4 h-4" />
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <x-empty-state 
                    title="Aucun projet sélectionné" 
                    description="Cliquez sur un projet pour voir ses détails"
                    icon="folder"
                />
            @endisset
        </x-card>
    </div>
</div>
@endsection
