<form action="{{ route('recommendations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
    @csrf
    <input type="hidden" name="analysis_id" value="{{ $analysis->id ?? '' }}">

    {{-- Description --}}
    <div>
        <label class="block text-sm font-semibold">Description</label>
        <textarea name="description" rows="3" required class="form-textarea w-full px-3 py-2 text-sm"></textarea>
    </div>

    {{-- Priorité --}}
    <div>
        <label class="block text-sm font-semibold">Priorité</label>
        <select name="priority" class="form-select w-full px-3 py-2 text-sm">
            <option value="Basse">Basse</option>
            <option value="Moyenne">Moyenne</option>
            <option value="Élevée">Élevée</option>
        </select>
    </div>

    {{-- Assigné à --}}
    <div>
        <label class="block text-sm font-semibold">Responsable assigné</label>
        <select name="assigned_to" class="form-select w-full px-3 py-2 text-sm">
            <option value="">-- Choisir un utilisateur --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Échéance --}}
    <div>
        <label class="block text-sm font-semibold">Échéance</label>
        <input type="date" name="due_date" class="form-input w-full px-3 py-2 text-sm">
    </div>

    {{-- Pièce jointe --}}
    <div>
        <label class="block text-sm font-semibold">Fichier (plan, note...)</label>
        <input type="file" name="file" class="form-input w-full px-3 py-2 text-sm">
    </div>

    <div class="text-right">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 text-sm rounded hover:bg-blue-700">
            Enregistrer
        </button>
    </div>
</form>
