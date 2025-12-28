@extends('tasks.layout')

@section('content')
@php use Carbon\Carbon; @endphp

<div class="space-y-6" x-data="{ showForm: false }">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">Tâches</h1>
            <p class="text-secondary-500 dark:text-secondary-400 mt-1">Suivez et gérez toutes les tâches</p>
        </div>
        <button @click="showForm = !showForm" class="btn btn-primary">
            <x-icon name="plus" class="w-4 h-4" />
            <span x-text="showForm ? 'Masquer' : 'Nouvelle tâche'"></span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Liste des tâches --}}
        <div class="lg:col-span-1">
            <x-card title="Liste des tâches" :padding="false">
                <div class="overflow-x-auto max-h-[600px] scrollbar-thin">
                    <table class="w-full text-sm">
                        <thead class="bg-secondary-50 dark:bg-secondary-800 sticky top-0">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-secondary-600 dark:text-secondary-400 uppercase">Tâche</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-secondary-600 dark:text-secondary-400 uppercase">Échéance</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-secondary-600 dark:text-secondary-400 uppercase">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary-200 dark:divide-secondary-700">
                            @forelse ($tasks as $task)
                                @php
                                    $isOverdue = $task->status !== 'Completed' && Carbon::parse($task->due_date)->isPast();
                                @endphp
                                <tr class="hover:bg-secondary-50 dark:hover:bg-secondary-800 cursor-pointer transition-colors {{ $isOverdue ? 'bg-danger-50 dark:bg-danger-900/20' : '' }}"
                                    onclick="window.location='{{ route('tasks.index', ['selected' => $task->id]) }}'">
                                    <td class="px-4 py-3">
                                        <div>
                                            <p class="font-medium text-secondary-900 dark:text-white">{{ $task->title }}</p>
                                            <p class="text-xs text-secondary-500 dark:text-secondary-400">{{ $task->site->name ?? '-' }}</p>
                                            @if ($isOverdue)
                                                <span class="inline-flex items-center gap-1 text-xs text-danger-600 dark:text-danger-400 mt-1">
                                                    <x-icon name="exclamation-triangle" class="w-3 h-3" />
                                                    En retard
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-sm text-secondary-600 dark:text-secondary-400">
                                        {{ Carbon::parse($task->due_date)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST" class="inline" onclick="event.stopPropagation()">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $task->status === 'To do' ? 'In Progress' : ($task->status === 'In Progress' ? 'Completed' : 'Completed') }}">
                                            @php
                                                $statusVariant = match($task->status) {
                                                    'Completed' => 'success',
                                                    'In Progress' => 'warning',
                                                    'To do' => 'danger',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <button type="submit">
                                                <x-badge :variant="$statusVariant" size="sm">{{ $task->status }}</x-badge>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-8 text-center">
                                        <x-empty-state 
                                            title="Aucune tâche" 
                                            description="Créez votre première tâche"
                                            icon="clipboard"
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>

        {{-- Formulaire d'ajout --}}
        <div class="lg:col-span-1" x-show="showForm" x-transition x-cloak>
            <x-card title="Nouvelle tâche" subtitle="Créer une nouvelle tâche">
                <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    @if ($errors->any())
                        <x-alert variant="danger" title="Erreurs">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-alert>
                    @endif

                    <x-input name="title" label="Titre de la tâche" placeholder="Titre" required />
                    
                    <div class="input-group">
                        <label for="description" class="label">Description</label>
                        <textarea name="description" id="description" rows="2" class="input" placeholder="Description de la tâche"></textarea>
                    </div>

                    <x-select name="site_id" label="Site" required>
                        <option value="">-- Choisir un site --</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}">{{ $site->name }}</option>
                        @endforeach
                    </x-select>

                    <x-select name="projet_id" label="Projet" required>
                        <option value="">-- Choisir un projet --</option>
                        @foreach ($projets as $project)
                            <option value="{{ $project->id }}">{{ $project->title }}</option>
                        @endforeach
                    </x-select>

                    <div class="grid grid-cols-2 gap-4">
                        <x-input type="date" name="start_date" label="Date de début" required />
                        <x-input type="date" name="due_date" label="Date d'échéance" required />
                    </div>

                    <x-select name="user_id" label="Responsable">
                        <option value="">-- Choisir --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </x-select>

                    <x-select name="status" label="Statut initial" :options="['To do' => 'À faire', 'In Progress' => 'En cours', 'Completed' => 'Terminé']" />

                    <div class="input-group">
                        <label class="label">Pièce jointe</label>
                        <input type="file" name="attachment" 
                               class="block w-full text-sm text-secondary-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                    </div>

                    <div class="input-group">
                        <label for="observations" class="label">Observations</label>
                        <textarea name="observations" id="observations" rows="2" class="input" placeholder="Notes additionnelles"></textarea>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="reset" class="btn btn-secondary flex-1">Annuler</button>
                        <button type="submit" class="btn btn-primary flex-1">Créer</button>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- Détails de la tâche sélectionnée --}}
        <div class="lg:col-span-1" x-show="!showForm || window.innerWidth >= 1024">
            @if ($selectedTask)
                <x-card>
                    <div class="space-y-4">
                        <div class="flex items-start justify-between">
                            <h3 class="text-xl font-bold text-secondary-900 dark:text-white">{{ $selectedTask->title }}</h3>
                            <a href="{{ route('tasks.edit', $selectedTask->id) }}" class="btn btn-ghost btn-sm">
                                <x-icon name="pencil" class="w-4 h-4" />
                            </a>
                        </div>
                        
                        @php
                            $isOverdue = $selectedTask->status !== 'Completed' && Carbon::parse($selectedTask->due_date)->isPast();
                        @endphp
                        
                        @if($isOverdue)
                            <x-alert variant="danger">
                                Cette tâche est en retard !
                            </x-alert>
                        @endif

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase">Site</p>
                                <p class="text-sm font-medium text-secondary-900 dark:text-white mt-1">{{ $selectedTask->site->name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase">Projet</p>
                                <p class="text-sm font-medium text-secondary-900 dark:text-white mt-1">{{ $selectedTask->project->title ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase">Assigné à</p>
                                <p class="text-sm font-medium text-secondary-900 dark:text-white mt-1">{{ $selectedTask->user->name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase">Statut</p>
                                <div class="mt-1">
                                    @php
                                        $statusVariant = match($selectedTask->status) {
                                            'Completed' => 'success',
                                            'In Progress' => 'warning',
                                            'To do' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <x-badge :variant="$statusVariant">{{ $selectedTask->status }}</x-badge>
                                </div>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase">Date de début</p>
                                <p class="text-sm font-medium text-secondary-900 dark:text-white mt-1">{{ $selectedTask->start_date }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase">Échéance</p>
                                <p class="text-sm font-medium {{ $isOverdue ? 'text-danger-600' : 'text-secondary-900 dark:text-white' }} mt-1">{{ $selectedTask->due_date }}</p>
                            </div>
                        </div>

                        @if($selectedTask->description)
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase">Description</p>
                                <p class="text-sm text-secondary-700 dark:text-secondary-300 mt-1">{{ $selectedTask->description }}</p>
                            </div>
                        @endif

                        @if($selectedTask->observations)
                            <div>
                                <p class="text-xs font-medium text-secondary-500 dark:text-secondary-400 uppercase">Observations</p>
                                <p class="text-sm text-secondary-700 dark:text-secondary-300 mt-1">{{ $selectedTask->observations }}</p>
                            </div>
                        @endif

                        @if ($selectedTask->attachment)
                            <div class="pt-2">
                                <a href="{{ Storage::url($selectedTask->attachment) }}" class="btn btn-secondary btn-sm" target="_blank">
                                    <x-icon name="download" class="w-4 h-4" />
                                    Télécharger la pièce jointe
                                </a>
                            </div>
                        @endif
                    </div>
                </x-card>
            @else
                <x-card>
                    <x-empty-state 
                        title="Aucune tâche sélectionnée" 
                        description="Cliquez sur une tâche pour voir ses détails"
                        icon="clipboard"
                    />
                </x-card>
            @endif
        </div>
    </div>
</div>
@endsection
