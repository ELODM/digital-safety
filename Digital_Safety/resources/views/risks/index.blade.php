@extends('risks.layout')

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">Déclaration de Risque</h1>
            <p class="text-secondary-500 dark:text-secondary-400 mt-1">Évaluez et suivez les risques de vos sites</p>
        </div>
        <form method="GET" action="{{ route('risks.pdf') }}" class="flex gap-2 items-center">
            <input type="date" name="filter_date" value="{{ request('filter_date') }}" class="input text-sm">
            <button type="submit" class="btn btn-primary">
                <x-icon name="download" class="w-4 h-4" />
                Exporter PDF
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
        {{-- Formulaire de déclaration --}}
        <x-card title="Nouveau risque" subtitle="Déclarer un nouveau risque identifié">
            <form action="{{ route('risks.store') }}" method="POST" enctype="multipart/form-data" id="riskForm" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-input name="type" label="Type de risque" placeholder="Ex: Chimique" required />
                    <x-input name="category" label="Catégorie" placeholder="Ex: Sécurité" required />
                    <x-input name="location" label="Lieu" placeholder="Zone ou localisation" />
                    <x-input name="projet_id" label="Projet associé" placeholder="Ex: Projet Alpha" />
                    <x-input name="raised_by" label="Déclaré par" placeholder="Nom du déclarant" required />
                    <x-input name="profile" label="Profil" placeholder="Ex: Technicien" />
                </div>
                
                <div class="input-group">
                    <label for="description" class="label">Description</label>
                    <textarea name="description" id="description" rows="3" class="input" placeholder="Décrivez le risque identifié..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="label">Indice de gravité</label>
                        <input type="range" name="gravity_index" min="1" max="5" value="3" 
                               class="w-full h-2 bg-secondary-200 rounded-lg appearance-none cursor-pointer dark:bg-secondary-700 accent-primary-600" 
                               id="graviteRange">
                        <div class="flex justify-between text-xs text-secondary-500 mt-1">
                            <span>1</span>
                            <span id="graviteLabel" class="font-semibold text-secondary-900 dark:text-white">3</span>
                            <span>5</span>
                        </div>
                    </div>
                    <div>
                        <label class="label">Indice de probabilité</label>
                        <input type="range" name="probability_index" min="1" max="5" value="3" 
                               class="w-full h-2 bg-secondary-200 rounded-lg appearance-none cursor-pointer dark:bg-secondary-700 accent-primary-600" 
                               id="probaRange">
                        <div class="flex justify-between text-xs text-secondary-500 mt-1">
                            <span>1</span>
                            <span id="probaLabel" class="font-semibold text-secondary-900 dark:text-white">3</span>
                            <span>5</span>
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-secondary-50 dark:bg-secondary-800 rounded-lg">
                    <p class="text-sm font-medium text-secondary-700 dark:text-secondary-300">
                        Criticité estimée : <span id="criticiteText" class="font-bold">Modérée</span>
                    </p>
                </div>

                <div class="input-group">
                    <label class="label">Pièce jointe</label>
                    <input type="file" name="attachment" accept="image/*,video/*" 
                           class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 dark:file:bg-primary-900/30 dark:file:text-primary-400">
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    <x-icon name="plus" class="w-4 h-4" />
                    Soumettre le risque
                </button>
            </form>
        </x-card>

        {{-- Matrice visuelle --}}
        <x-card title="Matrice de criticité" subtitle="Visualisation gravité × probabilité">
            <div id="matrice" class="grid grid-cols-5 gap-1.5"></div>
            <div class="mt-4 flex justify-center gap-4 text-xs">
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded bg-green-500"></span>
                    <span class="text-secondary-600 dark:text-secondary-400">Faible</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded bg-yellow-500"></span>
                    <span class="text-secondary-600 dark:text-secondary-400">Modérée</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded bg-orange-500"></span>
                    <span class="text-secondary-600 dark:text-secondary-400">Élevée</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded bg-red-600"></span>
                    <span class="text-secondary-600 dark:text-secondary-400">Critique</span>
                </div>
            </div>
        </x-card>
    </div>

    {{-- Historique des risques --}}
    <x-card title="Historique des risques" subtitle="Liste de tous les risques déclarés" :padding="false">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Catégorie</th>
                        <th>Lieu</th>
                        <th class="text-center">Gravité</th>
                        <th class="text-center">Probabilité</th>
                        <th class="text-center">Criticité</th>
                        <th>Déclarant</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($risks as $risk)
                        @php
                            $score = $risk->gravity_index * $risk->probability_index;
                            if ($score >= 15) {
                                $niveau = 'Critique';
                                $variant = 'danger';
                            } elseif ($score >= 10) {
                                $niveau = 'Élevée';
                                $variant = 'warning';
                            } elseif ($score >= 6) {
                                $niveau = 'Modérée';
                                $variant = 'warning';
                            } else {
                                $niveau = 'Faible';
                                $variant = 'success';
                            }
                        @endphp
                        <tr>
                            <td class="font-medium text-secondary-900 dark:text-white">{{ $risk->type }}</td>
                            <td>{{ $risk->category }}</td>
                            <td>{{ $risk->location }}</td>
                            <td class="text-center">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-medium bg-secondary-100 text-secondary-700 dark:bg-secondary-700 dark:text-secondary-300 rounded-full">
                                    {{ $risk->gravity_index }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-medium bg-secondary-100 text-secondary-700 dark:bg-secondary-700 dark:text-secondary-300 rounded-full">
                                    {{ $risk->probability_index }}
                                </span>
                            </td>
                            <td class="text-center">
                                <x-badge :variant="$variant">{{ $niveau }}</x-badge>
                            </td>
                            <td>{{ $risk->raised_by }}</td>
                            <td class="text-secondary-500">{{ $risk->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('risks.show', $risk->id) }}" class="p-1.5 text-secondary-500 hover:text-primary-600 transition-colors">
                                        <x-icon name="eye" class="w-4 h-4" />
                                    </a>
                                    <a href="{{ route('risks.edit', $risk->id) }}" class="p-1.5 text-secondary-500 hover:text-primary-600 transition-colors">
                                        <x-icon name="pencil" class="w-4 h-4" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-8">
                                <x-empty-state 
                                    title="Aucun risque enregistré" 
                                    description="Commencez par déclarer un nouveau risque"
                                    icon="shield-exclamation"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>

@push('scripts')
<script>
    const gravite = document.getElementById('graviteRange');
    const proba = document.getElementById('probaRange');
    const labelG = document.getElementById('graviteLabel');
    const labelP = document.getElementById('probaLabel');
    const criticite = document.getElementById('criticiteText');

    function updateCriticite() {
        const g = parseInt(gravite.value);
        const p = parseInt(proba.value);
        labelG.textContent = g;
        labelP.textContent = p;
        const score = g * p;
        if (score >= 15) {
            criticite.textContent = "Critique";
            criticite.className = "font-bold text-danger-600";
        } else if (score >= 10) {
            criticite.textContent = "Élevée";
            criticite.className = "font-bold text-orange-500";
        } else if (score >= 6) {
            criticite.textContent = "Modérée";
            criticite.className = "font-bold text-warning-500";
        } else {
            criticite.textContent = "Faible";
            criticite.className = "font-bold text-green-500";
        }
        renderMatrice();
    }

    function getCriticiteColor(score) {
        if (score >= 15) return 'bg-red-600 text-white';
        if (score >= 10) return 'bg-orange-500 text-white';
        if (score >= 6) return 'bg-yellow-500 text-black';
        return 'bg-green-500 text-white';
    }

    function renderMatrice() {
        const g = parseInt(gravite.value);
        const p = parseInt(proba.value);
        const matrice = document.getElementById('matrice');
        matrice.innerHTML = '';

        for (let i = 5; i >= 1; i--) {
            for (let j = 1; j <= 5; j++) {
                const score = i * j;
                const cell = document.createElement('div');
                const isSelected = (i === g && j === p);
                const highlight = isSelected ? 'ring-2 ring-secondary-900 dark:ring-white scale-110 z-10' : '';
                cell.className = `flex items-center justify-center h-10 rounded-lg text-sm font-semibold transition-all ${getCriticiteColor(score)} ${highlight}`;
                cell.innerText = score;
                matrice.appendChild(cell);
            }
        }
    }

    gravite.addEventListener('input', updateCriticite);
    proba.addEventListener('input', updateCriticite);
    updateCriticite();
</script>
@endpush
@endsection
