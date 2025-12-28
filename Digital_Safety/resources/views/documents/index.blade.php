@extends('documents.layout')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">Gestion des Documents</h1>
            <p class="text-secondary-500 dark:text-secondary-400 mt-1">Gérez vos documents HSE</p>
        </div>
        <a href="{{ route('documents.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="w-4 h-4" />
            Ajouter un document
        </a>
    </div>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    <x-card :padding="false">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Site</th>
                        <th>Date</th>
                        <th>Version</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                    <tr>
                        <td class="font-medium">{{ $document->id }}</td>
                        <td class="font-medium text-secondary-900 dark:text-white">{{ $document->titre }}</td>
                        <td>{{ $document->categorie }}</td>
                        <td>{{ $document->site->name ?? '-' }}</td>
                        <td class="text-secondary-500">{{ \Carbon\Carbon::parse($document->date_emission)->format('d/m/Y') }}</td>
                        <td>{{ $document->version }}</td>
                        <td>
                            @php
                                $statusVariant = $document->statut === 'Actif' ? 'success' : 'danger';
                            @endphp
                            <x-badge :variant="$statusVariant">{{ $document->statut }}</x-badge>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('documents.show', $document->id) }}" class="btn btn-ghost btn-sm" title="Voir">
                                    <x-icon name="eye" class="w-4 h-4" />
                                </a>
                                <a href="{{ route('documents.edit', $document->id) }}" class="btn btn-ghost btn-sm" title="Modifier">
                                    <x-icon name="pencil" class="w-4 h-4" />
                                </a>
                                <form action="{{ route('documents.destroy', $document->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm text-danger-600" title="Supprimer" onclick="return confirm('Êtes-vous sûr ?')">
                                        <x-icon name="trash" class="w-4 h-4" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-8">
                            <x-empty-state 
                                title="Aucun document" 
                                description="Aucun document n'a été ajouté pour le moment"
                                icon="document"
                            />
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection
