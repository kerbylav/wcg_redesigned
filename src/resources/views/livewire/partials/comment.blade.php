<div class="flex space-x-4 {{ $depth > 0 ? 'ml-' . ($depth * 8) : '' }}">
    <!-- Avatar -->
    <div class="flex-shrink-0">
        <img src="{{ $comment['author']['avatar'] }}" 
             alt="{{ $comment['author']['name'] }}" 
             class="w-10 h-10 rounded-full border-2 border-parchment-200 dark:border-ink-700">
    </div>
    
    <!-- Comment Content -->
    <div class="flex-1 min-w-0">
        <!-- Comment Header -->
        <div class="flex items-center space-x-2 mb-2">
            <h4 class="font-semibold text-ink-900 dark:text-parchment-100 text-sm">
                {{ $comment['author']['name'] }}
            </h4>
            
            @if($comment['author']['verified'])
                <svg class="w-4 h-4 text-quill-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
            @endif
            
            <span class="text-xs text-ink-500 dark:text-parchment-400">
                {{ $comment['created_at'] }}
                @if($comment['updated_at'])
                    <span class="ml-1">(изменено)</span>
                @endif
            </span>
        </div>
        
        <!-- Comment Text -->
        @if($editingComment === $comment['id'])
            <!-- Edit Form -->
            <form wire:submit="saveEdit" class="mb-4">
                <div class="relative">
                    <textarea wire:model="editContent"
                              rows="3"
                              class="block w-full px-3 py-2 text-sm border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 placeholder-ink-500 dark:placeholder-parchment-400 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200 resize-none"></textarea>
                    
                    @if($editContent)
                        <div class="absolute bottom-2 right-2 text-xs text-ink-500 dark:text-parchment-400">
                            {{ strlen($editContent) }}/2000
                        </div>
                    @endif
                </div>
                
                @error('editContent')
                    <p class="text-xs text-error-600 dark:text-error-400 mt-1">{{ $message }}</p>
                @enderror
                
                <div class="flex items-center space-x-2 mt-2">
                    <button type="submit" 
                            class="text-xs px-3 py-1 bg-quill-600 text-white rounded hover:bg-quill-700 transition-colors duration-200"
                            wire:loading.attr="disabled"
                            wire:target="saveEdit">
                        <span wire:loading.remove wire:target="saveEdit">Сохранить</span>
                        <span wire:loading wire:target="saveEdit">Сохранение...</span>
                    </button>
                    <button type="button" 
                            wire:click="cancelEdit"
                            class="text-xs px-3 py-1 text-ink-600 dark:text-parchment-300 hover:text-ink-800 dark:hover:text-parchment-100 transition-colors duration-200">
                        Отмена
                    </button>
                </div>
            </form>
        @else
            <!-- Comment Content -->
            <div class="prose prose-sm max-w-none mb-3">
                <p class="text-ink-700 dark:text-parchment-200 leading-relaxed">{{ $comment['content'] }}</p>
            </div>
        @endif
        
        <!-- Comment Actions -->
        <div class="flex items-center space-x-4 text-xs">
            <!-- Like Button -->
            <button wire:click="toggleCommentLike({{ $comment['id'] }})"
                    class="flex items-center space-x-1 text-ink-500 dark:text-parchment-400 hover:text-error-600 dark:hover:text-error-400 transition-colors duration-200 {{ $comment['is_liked'] ? 'text-error-600 dark:text-error-400' : '' }}">
                <svg class="w-4 h-4" fill="{{ $comment['is_liked'] ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.5c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 4 3 6.015 3 8.5s2.1 4.5 4.688 4.5L12 21l4.313-8C18.9 13 21 10.985 21 8.5z"/>
                </svg>
                @if($comment['likes_count'] > 0)
                    <span>{{ $comment['likes_count'] }}</span>
                @endif
            </button>
            
            <!-- Reply Button -->
            @if($depth < $maxDepth)
                <button wire:click="replyTo({{ $comment['id'] }})"
                        class="text-ink-500 dark:text-parchment-400 hover:text-quill-600 dark:hover:text-quill-400 transition-colors duration-200">
                    Ответить
                </button>
            @endif
            
            <!-- Edit Button -->
            @if($comment['can_edit'] && $editingComment !== $comment['id'])
                <button wire:click="editComment({{ $comment['id'] }})"
                        class="text-ink-500 dark:text-parchment-400 hover:text-manuscript-600 dark:hover:text-manuscript-400 transition-colors duration-200">
                    Редактировать
                </button>
            @endif
            
            <!-- Delete Button -->
            @if($comment['can_delete'])
                <button wire:click="deleteComment({{ $comment['id'] }})"
                        wire:confirm="Вы уверены, что хотите удалить этот комментарий?"
                        class="text-ink-500 dark:text-parchment-400 hover:text-error-600 dark:hover:text-error-400 transition-colors duration-200">
                    Удалить
                </button>
            @endif
            
            <!-- Report Button -->
            @if(!$comment['can_edit'] && !$comment['can_delete'])
                <button wire:click="reportComment({{ $comment['id'] }})"
                        class="text-ink-500 dark:text-parchment-400 hover:text-warning-600 dark:hover:text-warning-400 transition-colors duration-200">
                    Пожаловаться
                </button>
            @endif
        </div>
        
        <!-- Reply Form -->
        @if($replyingTo === $comment['id'])
            <div class="mt-4 pl-4 border-l-2 border-parchment-200 dark:border-ink-700">
                <form wire:submit="submitReply" class="space-y-3">
                    <div class="flex items-start space-x-3">
                        @auth
                            <img src="{{ Auth::user()->avatar ?? '/images/default-avatar.png' }}" 
                                 alt="{{ Auth::user()->name }}" 
                                 class="w-8 h-8 rounded-full flex-shrink-0 border border-parchment-300 dark:border-ink-700">
                        @endauth
                        
                        <div class="flex-1">
                            <div class="relative">
                                <textarea wire:model="replyContent"
                                          placeholder="Напишите ответ..."
                                          rows="3"
                                          class="block w-full px-3 py-2 text-sm border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 placeholder-ink-500 dark:placeholder-parchment-400 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200 resize-none"></textarea>
                                
                                @if($replyContent)
                                    <div class="absolute bottom-2 right-2 text-xs text-ink-500 dark:text-parchment-400">
                                        {{ strlen($replyContent) }}/2000
                                    </div>
                                @endif
                            </div>
                            
                            @error('replyContent')
                                <p class="text-xs text-error-600 dark:text-error-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button type="submit" 
                                class="text-xs px-4 py-2 bg-quill-600 text-white rounded-lg hover:bg-quill-700 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                                :disabled="!$wire.replyContent.trim()"
                                wire:loading.attr="disabled"
                                wire:target="submitReply">
                            <span wire:loading.remove wire:target="submitReply">Ответить</span>
                            <span wire:loading wire:target="submitReply">Отправка...</span>
                        </button>
                        <button type="button" 
                                wire:click="cancelReply"
                                class="text-xs px-4 py-2 text-ink-600 dark:text-parchment-300 hover:text-ink-800 dark:hover:text-parchment-100 transition-colors duration-200">
                            Отмена
                        </button>
                    </div>
                </form>
            </div>
        @endif
        
        <!-- Replies -->
        @if(!empty($comment['replies']) && $depth < $maxDepth)
            <div class="mt-6 space-y-4">
                @foreach($comment['replies'] as $reply)
                    @include('livewire.partials.comment', ['comment' => $reply, 'depth' => $depth + 1])
                @endforeach
            </div>
        @endif
        
        <!-- Show More Replies (if at max depth but more replies exist) -->
        @if(!empty($comment['replies']) && $depth >= $maxDepth)
            <div class="mt-4">
                <button class="text-xs text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 font-medium">
                    Показать {{ count($comment['replies']) }} ответов →
                </button>
            </div>
        @endif
    </div>
</div>