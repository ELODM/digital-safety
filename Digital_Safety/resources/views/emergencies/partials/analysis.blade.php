<div class="container mx-auto p-4 bg-white rounded shadow text-sm">
    @if($emergency)
    {{-- TITRE --}}
    <h2 class="text-lg font-semibold mb-4 border-b pb-2">Nouvelle Analyse – {{ $emergency->title ?? 'Non défini' }}</h2>

    {{-- FORMULAIRE PRINCIPAL --}}
    <form action="{{ route('analyses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <input type="hidden" name="emergency_id" value="{{ $emergency->id }}">

        {{-- MÉTHODOLOGIE --}}
        <div>
            <label class="block text-xs font-semibold mb-1" for="methodology">Méthodologie</label>
            <input type="text" id="methodology" name="methodology" placeholder="Ex : 5 Why, Ishikawa..." class="form-input w-full px-2 py-1 text-xs">
        </div>

        {{-- CAUSES --}}
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1" for="immediate_cause">Cause immédiate *</label>
                <textarea id="immediate_cause" name="immediate_cause" rows="2" required class="form-textarea w-full text-xs px-2 py-1"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1" for="root_cause">Cause racine *</label>
                <textarea id="root_cause" name="root_cause" rows="2" required class="form-textarea w-full text-xs px-2 py-1"></textarea>
            </div>
        </div>

        {{-- IMPACT & RECOMMANDATIONS --}}
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1" for="impact">Impact</label>
                <textarea id="impact" name="impact" rows="2" class="form-textarea w-full text-xs px-2 py-1"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1" for="recommendation_summary">Résumé des recommandations</label>
                <textarea id="recommendation_summary" name="recommendation_summary" rows="2" class="form-textarea w-full text-xs px-2 py-1"></textarea>
            </div>
        </div>

        {{-- FICHIER & DATE --}}
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1" for="file">Fichier (photo, rapport...)</label>
                <input type="file" name="file" class="form-input w-full text-xs px-2 py-1">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1" for="analyzed_at">Date</label>
                <input type="date" name="analyzed_at" class="form-input w-full text-xs px-2 py-1">
            </div>
        </div>

        {{-- BOUTON --}}
        <div class="text-right">
            <button type="submit" class="bg-blue-600 text-white text-xs px-4 py-1 rounded hover:bg-blue-700">
                Enregistrer
            </button>
        </div>
    </form>

    {{-- CONTRIBUTEURS --}}
    <div class="mt-6">
        <h3 class="text-sm font-semibold mb-2">👥 Ajouter des contributeurs</h3>
        <div class="grid grid-cols-3 gap-3 text-xs">
            @foreach($users as $user)
                <div class="flex flex-col border rounded p-2 bg-gray-50">
                    <label class="flex items-center space-x-2 mb-1">
                        <input type="checkbox" name="contributors[{{ $user->id }}][selected]" value="1" class="form-checkbox">
                        <span>{{ $user->name }}</span>
                    </label>
                    <input type="text" name="contributors[{{ $user->id }}][role]" placeholder="Rôle" class="form-input mb-1 px-2 py-1">
                    <input type="text" name="contributors[{{ $user->id }}][summary]" placeholder="Résumé contribution" class="form-input px-2 py-1">
                </div>
            @endforeach
        </div>
    </div>

    {{-- LISTE DES ANALYSES --}}
    @if(isset($analyses) && $analyses->count())
        <h3 class="text-lg font-semibold mt-6 mb-2">📋 Analyses enregistrées</h3>
        <div class="space-y-4 text-sm">
            @foreach($analyses as $analysis)
                <div class="border p-4 rounded bg-gray-50">
                    <p><strong>📅 Date :</strong> {{ \Carbon\Carbon::parse($analysis->analyzed_at)->format('d/m/Y') ?? 'Non précisée' }}</p>
                    <p><strong>🔍 Méthodologie :</strong> {{ $analysis->methodology ?? 'Non précisée' }}</p>
                    <p><strong>⚡ Cause immédiate :</strong> {{ $analysis->immediate_cause }}</p>
                    <p><strong>🧱 Cause racine :</strong> {{ $analysis->root_cause }}</p>
                    <p><strong>📊 Impact :</strong> {{ $analysis->impact ?? 'Non précisé' }}</p>
                    <p><strong>🧠 Recommandations :</strong> {{ $analysis->recommendation_summary ?? 'Aucune' }}</p>

                    @if($analysis->file)
                        <p><strong>📎 Fichier :</strong>
                          <a href="{{ Storage::url($analysis->file) }}" target="_blank" class="text-blue-600 hover:underline">>Voir le fichier</a>

                        </p>
                    @endif


                    {{-- CONTRIBUTEURS --}}
                    @if($analysis->contributors && $analysis->contributors->count())
                        <p class="mt-2 font-semibold">👥 Contributeurs :</p>
                        <ul class="ml-4 list-disc text-xs">
                            @foreach($analysis->contributors as $contributor)
                                <li>
                                    <span class="font-medium">{{ $contributor->name }}</span>
                                    <span class="text-gray-600">({{ $contributor->pivot->role ?? 'Rôle non défini' }})</span> :
                                    <span class="italic">{{ $contributor->pivot->contribution_summary ?? 'Aucune contribution précisée' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
    @else
    {{-- Message quand aucune urgence n'existe --}}
    <div class="text-center py-8">
        <div class="text-6xl mb-4">📋</div>
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucune urgence disponible</h3>
        <p class="text-gray-500">Créez d'abord une urgence dans l'onglet "Case" pour pouvoir ajouter une analyse.</p>
    </div>
    @endif
</div>
