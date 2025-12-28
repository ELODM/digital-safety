@props([
    'title' => 'Aucune donnée',
    'description' => null,
    'icon' => 'folder',
    'action' => null,
    'actionLabel' => 'Ajouter'
])

<div class="empty-state">
    <x-icon :name="$icon" class="empty-state-icon" />
    <h3 class="empty-state-title">{{ $title }}</h3>
    @if($description)
        <p class="empty-state-description">{{ $description }}</p>
    @endif
    @if($action)
        <div class="mt-6">
            <x-button :href="$action" icon="plus">
                {{ $actionLabel }}
            </x-button>
        </div>
    @endif
</div>

