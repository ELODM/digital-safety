@extends('emergencies.layout')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('emergencies.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Retour aux urgences
        </a>
    </div>

    <x-card>
        @php
            $severityVariant = match(strtolower($emergency->severity ?? '')) {
                'critical', 'critique' => 'danger',
                'major', 'majeure' => 'warning',
                default => 'success'
            };
        @endphp

        <div class="flex items-start justify-between mb-6">
        <div>
                <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ $emergency->title ?? $emergency->type }}</h1>
                <p class="text-secondary-500 dark:text-secondary-400 mt-1">Urgence #{{ $emergency->id }}</p>
            </div>
            <x-badge :variant="$severityVariant" class="text-base">{{ strtoupper($emergency->severity) }}</x-badge>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Type</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $emergency->type }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Site</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $emergency->site }}</p>
      </div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Localisation</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $emergency->location ?? 'Non spécifié' }}</p>
						</div>
				</div>
            <div class="space-y-4">
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Date et heure</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">
                        {{ \Carbon\Carbon::parse($emergency->date_time)->format('d/m/Y à H:i') }}
                    </p>
			</div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Déclaré par</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $emergency->reported_by }}</p>
						</div>
                <div>
                    <p class="text-xs font-medium text-secondary-500 uppercase">Sévérité</p>
                    <p class="text-secondary-900 dark:text-white font-medium mt-1">{{ $emergency->severity }}</p>
						</div>
						</div>
					</div>

        @if($emergency->preliminary_actions)
            @php
                $actions = is_string($emergency->preliminary_actions) ? json_decode($emergency->preliminary_actions, true) : $emergency->preliminary_actions;
            @endphp
            @if($actions && count($actions) > 0)
                <div class="mb-6">
                    <p class="text-xs font-medium text-secondary-500 uppercase mb-2">Actions préliminaires</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($actions as $action)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-primary-100 text-primary-700 dark:bg-primary-900/30 dark:text-primary-400">
                                <x-icon name="check-circle" class="w-4 h-4 mr-1" />
                                {{ $action }}
                            </span>
                        @endforeach
					</div>
                </div>
            @endif
        @endif

        <div class="mb-6">
            <p class="text-xs font-medium text-secondary-500 uppercase mb-2">Description</p>
            <div class="p-4 bg-secondary-50 dark:bg-secondary-800 rounded-lg">
                <p class="text-secondary-700 dark:text-secondary-300">{{ $emergency->description ?? 'Aucune description' }}</p>
				</div>
			</div>

        <div class="text-sm text-secondary-500 mb-6">
            Créé le {{ $emergency->created_at->format('d/m/Y à H:i') }}
	</div>

        <div class="flex gap-3">
            <a href="{{ route('emergencies.edit', $emergency->id) }}" class="btn btn-primary flex-1">
                <x-icon name="pencil" class="w-4 h-4" />
                Modifier
            </a>
            <form action="{{ route('emergencies.destroy', $emergency->id) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-full" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette urgence ?')">
                    <x-icon name="trash" class="w-4 h-4" />
                    Supprimer
                </button>
            </form>
        </div>
    </x-card>
</div>
@endsection
