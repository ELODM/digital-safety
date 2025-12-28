@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="flex items-center justify-between border-t border-secondary-200 dark:border-secondary-700 pt-4">
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="btn btn-secondary btn-sm opacity-50 cursor-not-allowed">Précédent</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-secondary btn-sm">Précédent</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-secondary btn-sm">Suivant</a>
            @else
                <span class="btn btn-secondary btn-sm opacity-50 cursor-not-allowed">Suivant</span>
            @endif
        </div>
        
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-secondary-600 dark:text-secondary-400">
                    Affichage de
                    <span class="font-medium">{{ $paginator->firstItem() }}</span>
                    à
                    <span class="font-medium">{{ $paginator->lastItem() }}</span>
                    sur
                    <span class="font-medium">{{ $paginator->total() }}</span>
                    résultats
                </p>
            </div>
            
            <div>
                <ul class="flex items-center gap-1">
                    {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <li>
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg text-secondary-400 cursor-not-allowed">
                                <x-icon name="chevron-left" class="w-4 h-4" />
                            </span>
                        </li>
                    @else
                        <li>
                            <a href="{{ $paginator->previousPageUrl() }}" class="flex items-center justify-center w-9 h-9 rounded-lg text-secondary-600 hover:bg-secondary-100 dark:text-secondary-400 dark:hover:bg-secondary-800 transition-colors">
                                <x-icon name="chevron-left" class="w-4 h-4" />
                            </a>
                        </li>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-primary-600 text-white text-sm font-medium">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" class="flex items-center justify-center w-9 h-9 rounded-lg text-secondary-600 hover:bg-secondary-100 dark:text-secondary-400 dark:hover:bg-secondary-800 text-sm font-medium transition-colors">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <li>
                            <a href="{{ $paginator->nextPageUrl() }}" class="flex items-center justify-center w-9 h-9 rounded-lg text-secondary-600 hover:bg-secondary-100 dark:text-secondary-400 dark:hover:bg-secondary-800 transition-colors">
                                <x-icon name="chevron-right" class="w-4 h-4" />
                            </a>
                        </li>
                    @else
                        <li>
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg text-secondary-400 cursor-not-allowed">
                                <x-icon name="chevron-right" class="w-4 h-4" />
                            </span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
@endif

