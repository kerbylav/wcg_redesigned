<div class="w-full max-w-4xl mx-auto">
    
    <!-- Comments Header -->
    @if($showTitle)
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 pb-6 border-b border-parchment-200 dark:border-ink-700">
            <div class="mb-4 sm:mb-0">
                <h2 class="heading-section">
                    Комментарии
                    @if($totalComments > 0)
                        <span class="text-ink-500 dark:text-parchment-400 font-normal">({{ $totalComments }})</span>
                    @endif
                </h2>
            </div>
            
            <!-- Sort Options -->
            @if($totalComments > 1)
                <div class="flex items-center space-x-2">
                    <label class="text-sm text-ink-600 dark:text-parchment-300">Сортировка:</label>
                    <select wire:model.live="sortBy" 
                            class="text-sm border border-parchment-300 dark:border-ink-700 rounded bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 px-3 py-1 focus:outline-none focus:ring-2 focus:ring-quill-500">
                        <option value="newest">Новые</option>
                        <option value="oldest">Старые</option>
                        <option value="popular">Популярные</option>
                    </select>
                </div>
            @endif
        </div>
    @endif

    <!-- Add Comment Form -->
    @if($showForm)
        <div class="mb-8">
            @auth
                <div class="flex items-start space-x-4">
                    <img src="{{ Auth::user()->avatar ?? '/images/default-avatar.png' }}" 
                         alt="{{ Auth::user()->name }}" 
                         class="w-10 h-10 rounded-full flex-shrink-0 border-2 border-quill-200 dark:border-quill-800">
                    
                    <div class="flex-1">
                        <form wire:submit="addComment" class="space-y-4">
                            <div class="relative">
                                <textarea wire:model="newComment"
                                          placeholder="Поделитесь своими мыслями о произведении..."
                                          rows="4"
                                          class="block w-full px-4 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 placeholder-ink-500 dark:placeholder-parchment-400 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200 resize-none"></textarea>
                                
                                @if($newComment)
                                    <div class="absolute bottom-3 right-3 text-xs text-ink-500 dark:text-parchment-400">
                                        {{ strlen($newComment) }}/2000
                                    </div>
                                @endif
                            </div>
                            
                            @error('newComment')
                                <p class="text-sm text-error-600 dark:text-error-400">{{ $message }}</p>
                            @enderror
                            
                            <div class="flex justify-end">
                                <button type="submit" 
                                        class="btn-primary disabled:opacity-50 disabled:cursor-not-allowed"
                                        :disabled="!$wire.newComment.trim()"
                                        wire:loading.attr="disabled"
                                        wire:target="addComment">
                                    <span wire:loading.remove wire:target="addComment">Опубликовать</span>
                                    <span wire:loading wire:target="addComment">Публикация...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="text-center p-8 bg-parchment-50 dark:bg-ink-800/50 rounded-lg border border-parchment-200 dark:border-ink-700">
                    <svg class="mx-auto h-12 w-12 text-ink-400 dark:text-parchment-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <h3 class="text-lg font-medium text-ink-900 dark:text-parchment-100 mb-2">Присоединяйтесь к обсуждению</h3>
                    <p class="text-ink-600 dark:text-parchment-300 mb-4">
                        Войдите в систему, чтобы оставить комментарий и поделиться своими мыслями
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-3">
                        <a href="{{ route('login') }}" class="btn-primary">Войти</a>
                        <a href="{{ route('register') }}" class="btn-secondary">Зарегистрироваться</a>
                    </div>
                </div>
            @endauth
        </div>
    @endif

    <!-- Comments List -->
    @if($isLoading)
        <!-- Loading State -->
        <div class="space-y-6">
            @for($i = 0; $i < 3; $i++)
                <div class="flex items-start space-x-4 animate-pulse">
                    <div class="w-10 h-10 bg-parchment-300 dark:bg-ink-700 rounded-full flex-shrink-0"></div>
                    <div class="flex-1 space-y-2">
                        <div class="h-4 bg-parchment-300 dark:bg-ink-700 rounded w-1/4"></div>
                        <div class="space-y-1">
                            <div class="h-3 bg-parchment-200 dark:bg-ink-700 rounded w-full"></div>
                            <div class="h-3 bg-parchment-200 dark:bg-ink-700 rounded w-3/4"></div>
                        </div>
                        <div class="h-3 bg-parchment-200 dark:bg-ink-700 rounded w-1/3"></div>
                    </div>
                </div>
            @endfor
        </div>
    @elseif(empty($comments))
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="mx-auto h-16 w-16 text-ink-400 dark:text-parchment-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <h3 class="text-lg font-medium text-ink-900 dark:text-parchment-100 mb-2">Пока нет комментариев</h3>
            <p class="text-ink-600 dark:text-parchment-300">Станьте первым, кто оставит комментарий к этому произведению!</p>
        </div>
    @else
        <!-- Comments -->
        <div class="space-y-6">
            @foreach($comments as $comment)
                @include('livewire.partials.comment', ['comment' => $comment, 'depth' => 0])
            @endforeach
        </div>
    @endif

    <!-- Notification System -->
    <div class="fixed top-4 right-4 z-50 space-y-2" 
         x-data="{ notifications: [] }"
         @comment-added.window="notifications.push({id: Date.now(), type: 'success', message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)"
         @reply-added.window="notifications.push({id: Date.now(), type: 'success', message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)"
         @comment-updated.window="notifications.push({id: Date.now(), type: 'success', message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)"
         @comment-deleted.window="notifications.push({id: Date.now(), type: 'success', message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)"
         @comment-reported.window="notifications.push({id: Date.now(), type: 'success', message: $event.detail.message}); setTimeout(() => notifications.shift(), 4000)"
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
                    <div class="flex-1">
                        <p class="text-sm text-ink-900 dark:text-parchment-100" x-text="notification.message"></p>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>