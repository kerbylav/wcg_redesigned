<div class="flex items-center space-x-1 {{ $variant === 'inline' ? 'justify-start' : 'justify-between' }}">
    <!-- Like Button -->
    <div class="relative">
        <button wire:click="toggleLike"
                @mouseenter="$wire.showLikeTooltip()"
                @mouseleave="$wire.hideTooltip()"
                class="{{ $this->getLikeButtonClass() }} {{ $animationClass }}"
                aria-label="{{ $isLiked ? 'Убрать из понравившихся' : 'Добавить в понравившиеся' }}"
                wire:loading.attr="disabled"
                wire:target="toggleLike">
            
            <div class="relative">
                @if($isLiked)
                    <!-- Filled Heart -->
                    <svg class="{{ $this->getIconSize() }}" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                @else
                    <!-- Outline Heart -->
                    <svg class="{{ $this->getIconSize() }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.5c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 4 3 6.015 3 8.5s2.1 4.5 4.688 4.5L12 21l4.313-8C18.9 13 21 10.985 21 8.5z"/>
                    </svg>
                @endif
                
                <!-- Loading Spinner Overlay -->
                <div wire:loading wire:target="toggleLike" 
                     class="absolute inset-0 flex items-center justify-center bg-white dark:bg-ink-800 rounded-full">
                    <div class="animate-spin rounded-full h-3 w-3 border-b-2 border-current"></div>
                </div>
            </div>
        </button>

        <!-- Like Count -->
        @if($likesCount > 0 || $isLiked)
            <div class="absolute -top-2 -right-2 bg-error-500 text-white text-xs rounded-full min-w-[1.25rem] h-5 flex items-center justify-center font-medium shadow-sm">
                <span class="px-1">{{ $likesCount }}</span>
            </div>
        @endif

        <!-- Like Tooltip -->
        @if($showTooltip === 'like')
            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-ink-900 dark:bg-parchment-100 text-white dark:text-ink-900 text-xs rounded whitespace-nowrap z-10"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-1">
                {{ $isLiked ? 'Убрать из понравившихся' : 'Добавить в понравившиеся' }}
                <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-t-4 border-t-ink-900 dark:border-t-parchment-100 border-l-4 border-l-transparent border-r-4 border-r-transparent"></div>
            </div>
        @endif
    </div>

    <!-- Bookmark Button (if enabled) -->
    @if($showBookmark)
        <div class="relative">
            <button wire:click="toggleBookmark"
                    @mouseenter="$wire.showBookmarkTooltip()"
                    @mouseleave="$wire.hideTooltip()"
                    class="{{ $this->getBookmarkButtonClass() }} {{ $animationClass }}"
                    aria-label="{{ $isBookmarked ? 'Убрать из избранного' : 'Добавить в избранное' }}"
                    wire:loading.attr="disabled"
                    wire:target="toggleBookmark">
                
                <div class="relative">
                    @if($isBookmarked)
                        <!-- Filled Bookmark -->
                        <svg class="{{ $this->getIconSize() }}" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17 3H7c-1.1 0-1.99.9-1.99 2L5 21l7-3 7 3V5c0-1.1-.9-2-2-2z"/>
                        </svg>
                    @else
                        <!-- Outline Bookmark -->
                        <svg class="{{ $this->getIconSize() }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/>
                        </svg>
                    @endif
                    
                    <!-- Loading Spinner Overlay -->
                    <div wire:loading wire:target="toggleBookmark" 
                         class="absolute inset-0 flex items-center justify-center bg-white dark:bg-ink-800 rounded-full">
                        <div class="animate-spin rounded-full h-3 w-3 border-b-2 border-current"></div>
                    </div>
                </div>
            </button>

            <!-- Bookmark Tooltip -->
            @if($showTooltip === 'bookmark')
                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-2 py-1 bg-ink-900 dark:bg-parchment-100 text-white dark:text-ink-900 text-xs rounded whitespace-nowrap z-10"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1">
                    {{ $isBookmarked ? 'Убрать из избранного' : 'Добавить в избранное' }}
                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-t-4 border-t-ink-900 dark:border-t-parchment-100 border-l-4 border-l-transparent border-r-4 border-r-transparent"></div>
                </div>
            @endif
        </div>
    @endif

    <!-- Like Count (for inline variant) -->
    @if($variant === 'inline' && ($likesCount > 0 || $isLiked))
        <span class="text-sm font-medium text-ink-600 dark:text-parchment-300 ml-1">
            {{ $likesCount }}
        </span>
    @endif
</div>

<!-- Success/Error Notifications -->
<div class="fixed top-4 right-4 z-50 space-y-2" 
     x-data="{ notifications: [] }"
     @auth-required.window="notifications.push({id: Date.now(), type: 'warning', message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)"
     @notification.window="notifications.push({id: Date.now(), type: $event.detail.type, message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)">
    
    <template x-for="notification in notifications" :key="notification.id">
        <div class="bg-white dark:bg-ink-800 border border-parchment-200 dark:border-ink-700 rounded-lg shadow-lg p-4 max-w-sm"
             :class="{
                'border-l-4 border-l-success-500': notification.type === 'success',
                'border-l-4 border-l-error-500': notification.type === 'error',
                'border-l-4 border-l-warning-500': notification.type === 'warning'
             }"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-full"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-full">
            
            <div class="flex items-start">
                <!-- Icon -->
                <div class="flex-shrink-0 mr-3">
                    <template x-if="notification.type === 'success'">
                        <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </template>
                    <template x-if="notification.type === 'error'">
                        <svg class="w-5 h-5 text-error-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                    </template>
                    <template x-if="notification.type === 'warning'">
                        <svg class="w-5 h-5 text-warning-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                        </svg>
                    </template>
                </div>
                
                <!-- Message -->
                <div class="flex-1">
                    <p class="text-sm text-ink-900 dark:text-parchment-100" x-text="notification.message"></p>
                </div>
            </div>
        </div>
    </template>
</div>