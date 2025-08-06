<div class="relative" 
     x-data="{ 
         focusedResultIndex: -1,
         handleKeydown(event) {
             if (event.key === 'ArrowDown') {
                 event.preventDefault();
                 $wire.selectNext();
                 this.focusedResultIndex = $wire.selectedIndex;
             } else if (event.key === 'ArrowUp') {
                 event.preventDefault();
                 $wire.selectPrevious();
                 this.focusedResultIndex = $wire.selectedIndex;
             } else if (event.key === 'Enter') {
                 event.preventDefault();
                 $wire.selectCurrent();
             } else if (event.key === 'Escape') {
                 event.preventDefault();
                 $wire.closeSearch();
             }
         }
     }"
     @click.away="$wire.closeSearch()">
    
    <!-- Search Input -->
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-ink-400 dark:text-parchment-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
            </svg>
        </div>
        
        <input type="text" 
               wire:model.live.debounce.300ms="query"
               @keydown="handleKeydown($event)"
               @focus="if (query.length >= 2) isOpen = true"
               class="block w-full pl-10 pr-12 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 placeholder-ink-500 dark:placeholder-parchment-400 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-all duration-200"
               placeholder="Поиск конкурсов, произведений, авторов..."
               autocomplete="off">
        
        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
            @if($loading)
                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-quill-600"></div>
            @elseif($query)
                <button type="button" 
                        wire:click="clearSearch"
                        class="text-ink-400 dark:text-parchment-500 hover:text-ink-600 dark:hover:text-parchment-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            @endif
        </div>
    </div>

    <!-- Search Results Dropdown -->
    @if($isOpen)
        <div class="absolute top-full left-0 right-0 mt-2 bg-white dark:bg-ink-800 border border-parchment-200 dark:border-ink-700 rounded-lg shadow-lg max-h-[80vh] overflow-hidden z-50"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-1">
            
            @if(!$loading && !empty($query) && $totalResults === 0)
                <!-- No Results -->
                <div class="p-6 text-center">
                    <svg class="mx-auto h-12 w-12 text-ink-400 dark:text-parchment-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                    </svg>
                    <h3 class="text-lg font-medium text-ink-900 dark:text-parchment-100 mb-2">Ничего не найдено</h3>
                    <p class="text-ink-600 dark:text-parchment-300">Попробуйте изменить поисковый запрос или воспользуйтесь другими ключевыми словами.</p>
                </div>
            @elseif(!$loading && $totalResults > 0)
                <div class="max-h-[70vh] overflow-y-auto">
                    
                    <!-- Contest Results -->
                    @if(!empty($results['contests']))
                        <div class="border-b border-parchment-200 dark:border-ink-700">
                            <div class="px-4 py-3 bg-parchment-50 dark:bg-ink-900/50">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-contest-600 dark:text-contest-400 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    <h4 class="text-sm font-semibold text-ink-700 dark:text-parchment-200">Конкурсы</h4>
                                    <span class="ml-2 text-xs text-ink-500 dark:text-parchment-400">({{ count($results['contests']) }})</span>
                                </div>
                            </div>
                            
                            @foreach($results['contests'] as $contest)
                                <div class="px-4 py-3 hover:bg-parchment-50 dark:hover:bg-ink-700/50 border-b border-parchment-100 dark:border-ink-700/50 last:border-0 cursor-pointer transition-colors duration-150"
                                     wire:click="selectResult('contest', '{{ $contest['id'] }}')">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center mb-1">
                                                <h5 class="font-medium text-ink-900 dark:text-parchment-100 mr-2">{{ $contest['title'] }}</h5>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                                    @if($contest['status'] === 'active') bg-contest-100 dark:bg-contest-900/30 text-contest-700 dark:text-contest-300
                                                    @elseif($contest['status'] === 'new') bg-success-100 dark:bg-success-900/30 text-success-700 dark:text-success-300
                                                    @endif">
                                                    @if($contest['status'] === 'active') Активный @else Новый @endif
                                                </span>
                                            </div>
                                            <div class="flex items-center space-x-4 text-sm text-ink-600 dark:text-parchment-300">
                                                <span>{{ $contest['type'] }}</span>
                                                <span>•</span>
                                                <span>{{ $contest['participants'] }} участников</span>
                                                <span>•</span>
                                                <span class="font-medium text-manuscript-600 dark:text-manuscript-400">{{ $contest['prize'] }}</span>
                                            </div>
                                        </div>
                                        <div class="text-right text-xs text-ink-500 dark:text-parchment-400">
                                            до {{ $contest['deadline'] }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Post Results -->
                    @if(!empty($results['posts']))
                        <div class="border-b border-parchment-200 dark:border-ink-700">
                            <div class="px-4 py-3 bg-parchment-50 dark:bg-ink-900/50">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-manuscript-600 dark:text-manuscript-400 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                    <h4 class="text-sm font-semibold text-ink-700 dark:text-parchment-200">Произведения</h4>
                                    <span class="ml-2 text-xs text-ink-500 dark:text-parchment-400">({{ count($results['posts']) }})</span>
                                </div>
                            </div>
                            
                            @foreach($results['posts'] as $post)
                                <div class="px-4 py-3 hover:bg-parchment-50 dark:hover:bg-ink-700/50 border-b border-parchment-100 dark:border-ink-700/50 last:border-0 cursor-pointer transition-colors duration-150"
                                     wire:click="selectResult('post', '{{ $post['id'] }}')">
                                    <div class="flex items-start space-x-3">
                                        <img src="{{ $post['author_avatar'] }}" 
                                             alt="{{ $post['author'] }}" 
                                             class="w-8 h-8 rounded-full flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between mb-1">
                                                <h5 class="font-medium text-ink-900 dark:text-parchment-100 truncate">{{ $post['title'] }}</h5>
                                                <div class="flex items-center ml-2 text-xs text-ink-500 dark:text-parchment-400">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                                    </svg>
                                                    {{ $post['likes'] }}
                                                </div>
                                            </div>
                                            <p class="text-sm text-ink-600 dark:text-parchment-300 line-clamp-2 mb-1">{{ $post['excerpt'] }}</p>
                                            <div class="flex items-center justify-between text-xs text-ink-500 dark:text-parchment-400">
                                                <div class="flex items-center space-x-2">
                                                    <span>{{ $post['author'] }}</span>
                                                    <span>•</span>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-quill-100 dark:bg-quill-900/30 text-quill-700 dark:text-quill-300 font-medium">
                                                        {{ $post['category'] }}
                                                    </span>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <span>{{ $post['reading_time'] }} мин чтения</span>
                                                    <span>•</span>
                                                    <span>{{ $post['published_at'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- User Results -->
                    @if(!empty($results['users']))
                        <div class="border-b border-parchment-200 dark:border-ink-700">
                            <div class="px-4 py-3 bg-parchment-50 dark:bg-ink-900/50">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-quill-600 dark:text-quill-400 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <h4 class="text-sm font-semibold text-ink-700 dark:text-parchment-200">Авторы</h4>
                                    <span class="ml-2 text-xs text-ink-500 dark:text-parchment-400">({{ count($results['users']) }})</span>
                                </div>
                            </div>
                            
                            @foreach($results['users'] as $user)
                                <div class="px-4 py-3 hover:bg-parchment-50 dark:hover:bg-ink-700/50 border-b border-parchment-100 dark:border-ink-700/50 last:border-0 cursor-pointer transition-colors duration-150"
                                     wire:click="selectResult('user', '{{ $user['id'] }}')">
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $user['avatar'] }}" 
                                             alt="{{ $user['name'] }}" 
                                             class="w-10 h-10 rounded-full flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center mb-1">
                                                <h5 class="font-medium text-ink-900 dark:text-parchment-100">{{ $user['name'] }}</h5>
                                                @if($user['verified'])
                                                    <svg class="w-4 h-4 text-quill-500 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                                    </svg>
                                                @endif
                                            </div>
                                            <p class="text-sm text-ink-600 dark:text-parchment-300 mb-1">{{ $user['bio'] }}</p>
                                            <div class="flex items-center space-x-4 text-xs text-ink-500 dark:text-parchment-400">
                                                <span>{{ $user['posts_count'] }} произведений</span>
                                                <span>•</span>
                                                <span>{{ number_format($user['followers']) }} подписчиков</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- View All Results -->
                    @if($totalResults > 0)
                        <div class="p-4">
                            <button wire:click="viewAllResults" 
                                    class="w-full btn-secondary text-center">
                                Посмотреть все результаты ({{ $totalResults }})
                            </button>
                        </div>
                    @endif
                </div>

            @elseif(empty($query) && !empty($recentSearches))
                <!-- Recent Searches -->
                <div class="p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-semibold text-ink-700 dark:text-parchment-200">Недавние запросы</h4>
                        <button wire:click="clearRecentSearches" 
                                class="text-xs text-ink-500 dark:text-parchment-400 hover:text-ink-700 dark:hover:text-parchment-200">
                            Очистить
                        </button>
                    </div>
                    <div class="space-y-1">
                        @foreach($recentSearches as $recentSearch)
                            <button wire:click="useRecentSearch('{{ $recentSearch }}')"
                                    class="flex items-center w-full px-3 py-2 text-left text-sm text-ink-700 dark:text-parchment-200 rounded hover:bg-parchment-100 dark:hover:bg-ink-700 transition-colors duration-150">
                                <svg class="w-4 h-4 text-ink-400 dark:text-parchment-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $recentSearch }}
                            </button>
                        @endforeach
                    </div>
                </div>

            @elseif(empty($query))
                <!-- Search Tips -->
                <div class="p-6">
                    <div class="text-center mb-4">
                        <svg class="mx-auto h-8 w-8 text-ink-400 dark:text-parchment-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                        <h4 class="text-sm font-medium text-ink-700 dark:text-parchment-200 mb-2">Что можно найти?</h4>
                    </div>
                    <div class="space-y-2 text-sm text-ink-600 dark:text-parchment-300">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-contest-500 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            Литературные конкурсы и премии
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-manuscript-500 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                            Произведения и публикации
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-quill-500 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Авторы и участники сообщества
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>