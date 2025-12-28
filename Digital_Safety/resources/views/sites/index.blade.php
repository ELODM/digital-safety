@extends('sites.layout')

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">Sites</h1>
            <p class="text-secondary-500 dark:text-secondary-400 mt-1">Gérez tous les sites de votre organisation</p>
        </div>
        <a href="{{ route('sites.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="w-4 h-4" />
            Ajouter un site
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        {{-- Sites List --}}
        <div class="lg:col-span-1">
            <x-card title="Liste des sites" :padding="false">
                {{-- Search --}}
                <div class="p-4 border-b border-secondary-200 dark:border-secondary-700">
                    <div class="relative">
                        <x-icon name="magnifying-glass" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary-400" />
                        <input type="text" placeholder="Rechercher un site..." 
                               class="input pl-10 text-sm" id="searchSites">
                    </div>
                </div>

                {{-- Filter Buttons --}}
                <div class="flex gap-2 p-4 border-b border-secondary-200 dark:border-secondary-700">
                    <button class="badge badge-secondary hover:bg-secondary-200 transition-colors cursor-pointer">Tous</button>
                    <button class="badge badge-primary hover:bg-primary-200 transition-colors cursor-pointer">Production</button>
                    <button class="badge badge-info hover:bg-info-200 transition-colors cursor-pointer">Stockage</button>
        </div>

                {{-- Sites Table --}}
                <div class="overflow-x-auto max-h-96 scrollbar-thin">
                    <table class="w-full text-sm">
                        <thead class="bg-secondary-50 dark:bg-secondary-800 sticky top-0">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-secondary-600 dark:text-secondary-400 uppercase">Nom</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-secondary-600 dark:text-secondary-400 uppercase">Type</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-secondary-600 dark:text-secondary-400 uppercase">Incidents</th>
                </tr>
            </thead>
                        <tbody class="divide-y divide-secondary-200 dark:divide-secondary-700">
                            @forelse($sites as $site)
                                <tr class="hover:bg-secondary-50 dark:hover:bg-secondary-800 cursor-pointer transition-colors"
    onclick="window.location.href='{{ route('sites.index', ['selected' => $site->id]) }}'">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-secondary-900 dark:text-white">{{ $site->name }}</div>
                                        <div class="text-xs text-secondary-500 dark:text-secondary-400">{{ optional($site->responsible)->name ?? 'Non assigné' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-badge :variant="$site->type === 'Production' ? 'primary' : ($site->type === 'Stockage' ? 'info' : 'secondary')">
                                            {{ $site->type }}
                                        </x-badge>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($site->incidents->count() > 0)
                                            <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-medium bg-danger-100 text-danger-700 dark:bg-danger-900/30 dark:text-danger-400 rounded-full">
                                                {{ $site->incidents->count() }}
                                            </span>
                                        @else
                                            <span class="text-secondary-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center text-secondary-500 dark:text-secondary-400">
                                        Aucun site trouvé
                                    </td>
                </tr>
                            @endforelse
            </tbody>
        </table>
                </div>
            </x-card>
    </div>

        {{-- Add Site Form --}}
        <div class="lg:col-span-1">
            <x-card title="Ajouter un site" subtitle="Créer un nouveau site">
                <form action="{{ route('sites.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
                    
                    <x-input name="name" label="Nom du site" placeholder="Entrez le nom du site" required />
                    
                    <x-select name="type" label="Type de site" :options="['Production' => 'Production', 'Stockage' => 'Stockage', 'Laboratoire' => 'Laboratoire']" required />
                    
                    <x-select name="status" label="Statut" :options="['Actif' => 'Actif', 'Inactif' => 'Inactif']" />
                    
                    <x-input name="responsible_id" label="Responsable" placeholder="ID du responsable" />
                    
                    <div class="input-group">
                        <label for="description" class="label">Description</label>
                        <textarea name="description" id="description" rows="3" class="input" placeholder="Description du site"></textarea>
            </div>
                    
                    <x-input name="location" label="Localisation" placeholder="Adresse ou zone" />
                    
                    <div class="input-group">
                        <label for="document" class="label">Document</label>
                        <input type="file" name="document" id="document" 
                               class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 dark:file:bg-primary-900/30 dark:file:text-primary-400">
    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="reset" class="btn btn-secondary flex-1">Annuler</button>
                        <button type="submit" class="btn btn-primary flex-1">Enregistrer</button>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- Site Details --}}
        <div class="lg:col-span-1">
            @isset($selectedSite)
                <x-card :padding="false">
                    {{-- Header --}}
                    <div class="p-6 border-b border-secondary-200 dark:border-secondary-700">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-xl font-bold text-secondary-900 dark:text-white">{{ $selectedSite->name }}</h3>
                                <x-badge :variant="$selectedSite->status === 'Actif' ? 'success' : 'secondary'" class="mt-2">
                                    {{ $selectedSite->status ?? 'Actif' }}
                                </x-badge>
                            </div>
                            <a href="{{ route('sites.edit', $selectedSite->id) }}" class="btn btn-ghost btn-sm">
                                <x-icon name="pencil" class="w-4 h-4" />
                                Modifier
                            </a>
                        </div>
                    </div>
                    
                    {{-- Details --}}
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">Type</p>
                            <p class="text-sm font-medium text-secondary-900 dark:text-white mt-1">{{ $selectedSite->type }}</p>
                        </div>
                        
                        <div>
                            <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">Responsable</p>
                            <p class="text-sm font-medium text-secondary-900 dark:text-white mt-1">{{ optional($selectedSite->responsible)->name ?? 'Non assigné' }}</p>
                        </div>
                        
                        <div>
                            <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">Localisation</p>
                            <p class="text-sm font-medium text-secondary-900 dark:text-white mt-1">{{ $selectedSite->location ?? 'Non spécifié' }}</p>
                        </div>
                        
                        @if($selectedSite->description)
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">Description</p>
                                <p class="text-sm text-secondary-700 dark:text-secondary-300 mt-1">{{ $selectedSite->description }}</p>
                            </div>
                        @endif
                    </div>
                    
                    {{-- Incidents --}}
                    @if($selectedSite->incidents->count() > 0)
                        <div class="border-t border-secondary-200 dark:border-secondary-700">
                            <div class="p-4 bg-secondary-50 dark:bg-secondary-800/50">
                                <h4 class="text-sm font-semibold text-secondary-900 dark:text-white">Incidents ({{ $selectedSite->incidents->count() }})</h4>
                            </div>
                            <div class="max-h-48 overflow-y-auto scrollbar-thin">
                                <table class="w-full text-sm">
                                    <thead class="bg-secondary-50 dark:bg-secondary-800 sticky top-0">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-600 dark:text-secondary-400">Date</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-600 dark:text-secondary-400">Titre</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-secondary-600 dark:text-secondary-400">Statut</th>
                    </tr>
                </thead>
                                    <tbody class="divide-y divide-secondary-200 dark:divide-secondary-700">
                                        @foreach($selectedSite->incidents as $incident)
                                            <tr class="hover:bg-secondary-50 dark:hover:bg-secondary-800">
                                                <td class="px-4 py-2 text-secondary-600 dark:text-secondary-400">{{ $incident->date }}</td>
                                                <td class="px-4 py-2 text-secondary-900 dark:text-white">{{ Str::limit($incident->title, 20) }}</td>
                                                <td class="px-4 py-2">
                                                    <x-badge :variant="$incident->status === 'Résolu' ? 'success' : 'warning'" size="sm">
                                                        {{ $incident->status }}
                                                    </x-badge>
                                                </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
                            </div>
                        </div>
                    @endif
                    
                    {{-- Documents --}}
                    @if($selectedSite->documents->count() > 0)
                        <div class="border-t border-secondary-200 dark:border-secondary-700 p-4">
                            <h4 class="text-sm font-semibold text-secondary-900 dark:text-white mb-3">Documents joints</h4>
                            <div class="space-y-2">
                                @foreach($selectedSite->documents as $doc)
                                    <div class="flex items-center justify-between p-3 bg-secondary-50 dark:bg-secondary-800 rounded-lg">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-danger-100 dark:bg-danger-900/30 rounded-lg flex items-center justify-center">
                                                <x-icon name="document" class="w-4 h-4 text-danger-600 dark:text-danger-400" />
                                            </div>
                                            <span class="text-sm font-medium text-secondary-900 dark:text-white">{{ $doc->name }}</span>
                                        </div>
                                        <span class="text-xs text-secondary-500 dark:text-secondary-400">
                                            {{ round(Storage::size('public/'.$doc->path)/1024) }} KB
                                        </span>
                                    </div>
                @endforeach
                            </div>
            </div>
                    @endif
                </x-card>
    @else
                <x-card>
                    <x-empty-state 
                        title="Aucun site sélectionné" 
                        description="Cliquez sur un site dans la liste pour voir ses détails"
                        icon="location"
                    />
                </x-card>
    @endisset
        </div>
    </div>
</div>
@endsection
