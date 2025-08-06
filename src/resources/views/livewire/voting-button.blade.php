<div class="flex flex-col space-y-3">
    
    <!-- Star Rating -->
    <div class="flex items-center space-x-1" 
         x-data="{ hoveredStar: 0 }"
         @mouseleave="hoveredStar = 0">
        
        @for($i = 1; $i <= $maxRating; $i++)
            <button @if($canVote) 
                        wire:click="vote({{ $i }})"
                        @mouseenter="hoveredStar = {{ $i }}"
                        wire:loading.attr="disabled"
                        wire:target="vote"
                    @endif
                    class="{{ $this->getStarClass($i) }} 
                           {{ $isVoting ? 'opacity-50 cursor-not-allowed' : '' }}"
                    :class="{ 
                        '{{ str_replace('text-parchment-300 dark:text-ink-600', 'text-manuscript-300', $this->getStarClass($i)) }}': hoveredStar >= {{ $i }} && $wire.canVote,
                        'scale-110': hoveredStar === {{ $i }} && $wire.canVote
                    }"
                    title="{{ $this->getVotingMessage() }}"
                    @if(!$canVote) disabled @endif>
                
                <!-- Filled Star -->
                <svg fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                
                <!-- Loading Overlay -->
                @if($isVoting)
                    <div class="absolute inset-0 flex items-center justify-center bg-white dark:bg-ink-800 rounded-full">
                        <div class="animate-spin rounded-full h-3 w-3 border-b-2 border-current"></div>
                    </div>
                @endif
            </button>
        @endfor
        
        <!-- Clear Rating Button -->
        @if($canVote && $userRating > 0)
            <button wire:click="removeVote"
                    wire:loading.attr="disabled"
                    wire:target="removeVote"
                    class="ml-2 p-1 text-xs text-ink-500 dark:text-parchment-400 hover:text-error-600 dark:hover:text-error-400 transition-colors duration-200"
                    title="Удалить оценку">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        @endif
    </div>
    
    <!-- Rating Information -->
    <div class="flex items-center justify-between text-sm">
        <div class="flex items-center space-x-4">
            <!-- Average Rating -->
            @if($showAverage && $totalVotes > 0)
                <div class="flex items-center space-x-1 text-manuscript-600 dark:text-manuscript-400">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <span class="font-medium">{{ $averageRating }}</span>
                    <span class="text-ink-500 dark:text-parchment-400">
                        ({{ $totalVotes }} {{ $totalVotes === 1 ? 'голос' : 'голосов' }})
                    </span>
                </div>
            @elseif($totalVotes === 0)
                <div class="text-ink-500 dark:text-parchment-400">
                    Пока нет оценок
                </div>
            @endif
            
            <!-- User Rating -->
            @if($userRating > 0)
                <div class="text-quill-600 dark:text-quill-400 font-medium">
                    Ваша оценка: {{ $userRating }}/{{ $maxRating }}
                </div>
            @endif
        </div>
        
        <!-- Permission Message -->
        @if(!$canVote)
            <div class="text-xs text-ink-500 dark:text-parchment-400 italic">
                {{ $this->getVotingMessage() }}
            </div>
        @endif
    </div>
    
    <!-- Rating Distribution (Optional) -->
    @if($showAverage && $totalVotes > 5)
        <details class="text-xs">
            <summary class="cursor-pointer text-ink-600 dark:text-parchment-300 hover:text-quill-600 dark:hover:text-quill-400">
                Показать распределение оценок
            </summary>
            <div class="mt-2 space-y-1">
                @for($rating = 5; $rating >= 1; $rating--)
                    @php
                        // Mock distribution data - replace with real data
                        $count = rand(0, max(1, floor($totalVotes / 3)));
                        $percentage = $totalVotes > 0 ? ($count / $totalVotes) * 100 : 0;
                    @endphp
                    <div class="flex items-center space-x-2">
                        <span class="w-3">{{ $rating }}</span>
                        <svg class="w-3 h-3 text-manuscript-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        <div class="flex-1 bg-parchment-200 dark:bg-ink-700 rounded-full h-2">
                            <div class="bg-manuscript-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="w-8 text-right">{{ $count }}</span>
                    </div>
                @endfor
            </div>
        </details>
    @endif
    
    <!-- Notification Messages -->
    <div x-data="{ notifications: [] }"
         @voting-success.window="notifications.push({id: Date.now(), type: 'success', message: $event.detail.message}); setTimeout(() => notifications.shift(), 3000)"
         @voting-error.window="notifications.push({id: Date.now(), type: 'error', message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)"
         @auth-required.window="notifications.push({id: Date.now(), type: 'warning', message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)">
        
        <template x-for="notification in notifications" :key="notification.id">
            <div class="mt-2 p-2 rounded text-xs"
                 :class="{
                    'bg-success-50 dark:bg-success-900/20 text-success-800 dark:text-success-200 border border-success-200 dark:border-success-800': notification.type === 'success',
                    'bg-error-50 dark:bg-error-900/20 text-error-800 dark:text-error-200 border border-error-200 dark:border-error-800': notification.type === 'error',
                    'bg-warning-50 dark:bg-warning-900/20 text-warning-800 dark:text-warning-200 border border-warning-200 dark:border-warning-800': notification.type === 'warning'
                 }"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-1">
                
                <div class="flex items-center">
                    <div class="flex-shrink-0 mr-2">
                        <template x-if="notification.type === 'success'">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                        </template>
                        <template x-if="notification.type === 'error'">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                            </svg>
                        </template>
                        <template x-if="notification.type === 'warning'">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                            </svg>
                        </template>
                    </div>
                    <p x-text="notification.message" class="flex-1"></p>
                </div>
            </div>
        </template>
    </div>
</div>