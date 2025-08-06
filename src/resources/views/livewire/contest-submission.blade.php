<div class="card max-w-4xl mx-auto">
    @if($submissionSuccess)
        <!-- Success State -->
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-success-100 dark:bg-success-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-ink-900 dark:text-parchment-100 mb-4">Заявка отправлена!</h3>
            <p class="text-lg text-ink-600 dark:text-parchment-300 mb-6">
                Ваша работа успешно отправлена на конкурс "{{ $contestTitle }}". Мы свяжемся с вами после завершения отбора.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <button wire:click="resetForm" class="btn-secondary">
                    Подать еще одну заявку
                </button>
                <a href="{{ route('contests.index') }}" class="btn-primary">
                    Посмотреть другие конкурсы
                </a>
            </div>
        </div>
    @else
        <!-- Form Header -->
        <div class="mb-8 pb-6 border-b border-parchment-200 dark:border-ink-700">
            <h2 class="heading-section mb-4">Подача заявки на конкурс</h2>
            <p class="text-lg text-ink-600 dark:text-parchment-300">
                Конкурс: <span class="font-semibold text-ink-900 dark:text-parchment-100">{{ $contestTitle }}</span>
            </p>
        </div>

        <form wire:submit="submit" class="space-y-8">
            
            <!-- Auth Check -->
            @guest
                <div class="p-4 bg-warning-50 dark:bg-warning-900/20 border border-warning-200 dark:border-warning-800 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-warning-600 dark:text-warning-400 mr-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                        </svg>
                        <div>
                            <p class="text-warning-800 dark:text-warning-200">
                                Необходимо <a href="{{ route('login') }}" class="underline hover:text-warning-900 dark:hover:text-warning-100">войти в систему</a> 
                                или <a href="{{ route('register') }}" class="underline hover:text-warning-900 dark:hover:text-warning-100">зарегистрироваться</a> 
                                для подачи заявки.
                            </p>
                        </div>
                    </div>
                </div>
            @endguest

            <!-- Submission Type Toggle -->
            <div>
                <label class="text-base font-semibold text-ink-900 dark:text-parchment-100 block mb-4">
                    Способ подачи произведения
                </label>
                <div class="flex space-x-4">
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" wire:model.live="submissionType" value="text" 
                               class="sr-only">
                        <div class="relative">
                            <div class="w-6 h-6 border-2 rounded-full transition-colors duration-200 {{ $submissionType === 'text' ? 'border-quill-600 dark:border-quill-400 bg-quill-600 dark:bg-quill-400' : 'border-parchment-400 dark:border-ink-600' }}">
                                @if($submissionType === 'text')
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-2 h-2 bg-white rounded-full"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <span class="ml-3 text-ink-700 dark:text-parchment-200">Ввести текст</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" wire:model.live="submissionType" value="file" 
                               class="sr-only">
                        <div class="relative">
                            <div class="w-6 h-6 border-2 rounded-full transition-colors duration-200 {{ $submissionType === 'file' ? 'border-quill-600 dark:border-quill-400 bg-quill-600 dark:bg-quill-400' : 'border-parchment-400 dark:border-ink-600' }}">
                                @if($submissionType === 'file')
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="w-2 h-2 bg-white rounded-full"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <span class="ml-3 text-ink-700 dark:text-parchment-200">Загрузить файл</span>
                    </label>
                </div>
            </div>

            <!-- Title Field -->
            <div>
                <label for="title" class="block text-base font-semibold text-ink-900 dark:text-parchment-100 mb-2">
                    Название произведения *
                </label>
                <input type="text" 
                       id="title"
                       wire:model="title"
                       class="block w-full px-4 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 placeholder-ink-500 dark:placeholder-parchment-400 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200"
                       placeholder="Введите название вашего произведения">
                @error('title')
                    <p class="mt-2 text-sm text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content or File Upload -->
            @if($submissionType === 'text')
                <!-- Text Content -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="content" class="block text-base font-semibold text-ink-900 dark:text-parchment-100">
                            Текст произведения *
                        </label>
                        <div class="text-sm {{ $this->getWordCountColor() }}">
                            {{ $wordCount }} / {{ $maxWords }} слов
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="mb-3 bg-parchment-200 dark:bg-ink-700 rounded-full h-2 overflow-hidden">
                        <div class="h-full {{ $this->getProgressBarColor() }} transition-all duration-300"
                             style="width: {{ $this->getProgressPercentage() }}%">
                        </div>
                    </div>
                    
                    <textarea id="content"
                              wire:model.live.debounce.300ms="content"
                              rows="12"
                              class="block w-full px-4 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 placeholder-ink-500 dark:placeholder-parchment-400 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200 font-serif leading-relaxed resize-y"
                              placeholder="Вставьте или введите текст своего произведения здесь..."></textarea>
                    
                    <!-- Character count -->
                    <div class="flex justify-between items-center mt-2 text-sm text-ink-500 dark:text-parchment-400">
                        <span>{{ $characterCount }} символов</span>
                        @if($wordCount > 0)
                            <span>Примерное время чтения: {{ ceil($wordCount / 200) }} мин</span>
                        @endif
                    </div>
                    
                    @error('content')
                        <p class="mt-2 text-sm text-error-600 dark:text-error-400">{{ $message }}</p>
                    @enderror
                </div>
            @else
                <!-- File Upload -->
                <div>
                    <label for="file" class="block text-base font-semibold text-ink-900 dark:text-parchment-100 mb-2">
                        Загрузить файл *
                    </label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-parchment-300 dark:border-ink-700 border-dashed rounded-lg hover:border-quill-400 dark:hover:border-quill-600 transition-colors duration-200">
                        <div class="space-y-1 text-center">
                            @if($file)
                                <!-- File Selected -->
                                <div class="flex items-center justify-center">
                                    <svg class="w-12 h-12 text-success-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm text-success-600 dark:text-success-400 font-medium">
                                    {{ $file->getClientOriginalName() }}
                                </p>
                                <p class="text-xs text-ink-500 dark:text-parchment-400">
                                    {{ round($file->getSize() / 1024, 1) }} КБ
                                </p>
                                <button type="button" 
                                        wire:click="$set('file', null)"
                                        class="text-xs text-error-600 dark:text-error-400 hover:text-error-700 dark:hover:text-error-300 underline">
                                    Удалить файл
                                </button>
                            @else
                                <!-- No File Selected -->
                                <svg class="mx-auto h-12 w-12 text-ink-400 dark:text-parchment-500" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <div class="flex text-sm text-ink-600 dark:text-parchment-300">
                                    <label for="file-upload" class="relative cursor-pointer bg-white dark:bg-ink-800 rounded-md font-medium text-quill-600 dark:text-quill-400 hover:text-quill-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-quill-500">
                                        <span>Загрузите файл</span>
                                        <input id="file-upload" 
                                               wire:model="file" 
                                               type="file" 
                                               class="sr-only"
                                               accept=".pdf,.doc,.docx,.txt">
                                    </label>
                                    <p class="pl-1">или перетащите сюда</p>
                                </div>
                                <p class="text-xs text-ink-500 dark:text-parchment-400">
                                    PDF, DOC, DOCX, TXT до 10 МБ
                                </p>
                            @endif
                        </div>
                    </div>
                    @error('file')
                        <p class="mt-2 text-sm text-error-600 dark:text-error-400">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <!-- Author Notes -->
            <div>
                <label for="author-notes" class="block text-base font-semibold text-ink-900 dark:text-parchment-100 mb-2">
                    Комментарии автора <span class="text-sm font-normal text-ink-500 dark:text-parchment-400">(необязательно)</span>
                </label>
                <textarea id="author-notes"
                          wire:model="authorNotes"
                          rows="3"
                          class="block w-full px-4 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 placeholder-ink-500 dark:placeholder-parchment-400 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200"
                          placeholder="Дополнительная информация о произведении, источники вдохновения или пожелания к оценке..."></textarea>
                @error('authorNotes')
                    <p class="mt-2 text-sm text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Terms Agreement -->
            <div>
                <label class="flex items-start cursor-pointer">
                    <input type="checkbox" 
                           wire:model="agreesToTerms"
                           class="mt-1 w-5 h-5 text-quill-600 dark:text-quill-400 border-parchment-300 dark:border-ink-700 rounded focus:ring-quill-500 focus:ring-2">
                    <div class="ml-3 text-sm">
                        <p class="text-ink-700 dark:text-parchment-200">
                            Я согласен с <a href="{{ route('rules') }}" target="_blank" class="text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 underline">правилами конкурса</a> 
                            и <a href="{{ route('privacy') }}" target="_blank" class="text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 underline">политикой конфиденциальности</a>. *
                        </p>
                        <p class="text-ink-500 dark:text-parchment-400 mt-1">
                            Подавая заявку, вы подтверждаете, что произведение является оригинальным и не нарушает авторские права третьих лиц.
                        </p>
                    </div>
                </label>
                @error('terms')
                    <p class="mt-2 text-sm text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Error Messages -->
            @error('auth')
                <div class="p-4 bg-error-50 dark:bg-error-900/20 border border-error-200 dark:border-error-800 rounded-lg">
                    <p class="text-error-800 dark:text-error-200">{{ $message }}</p>
                </div>
            @enderror

            @error('general')
                <div class="p-4 bg-error-50 dark:bg-error-900/20 border border-error-200 dark:border-error-800 rounded-lg">
                    <p class="text-error-800 dark:text-error-200">{{ $message }}</p>
                </div>
            @enderror

            <!-- Loading State -->
            <div wire:loading wire:target="submit" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white dark:bg-ink-800 rounded-lg p-8 text-center max-w-sm mx-4">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-quill-600 mx-auto mb-4"></div>
                    <p class="text-ink-700 dark:text-parchment-200">Отправка заявки...</p>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-parchment-200 dark:border-ink-700">
                <button type="submit" 
                        class="btn-primary px-8 py-4 text-lg font-semibold disabled:opacity-50 disabled:cursor-not-allowed flex-1 sm:flex-none"
                        :disabled="!$wire.agreesToTerms"
                        wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submit">Подать заявку</span>
                    <span wire:loading wire:target="submit">Отправка...</span>
                </button>
                <button type="button" 
                        wire:click="resetForm"
                        class="btn-secondary px-8 py-4 text-lg font-semibold">
                    Очистить форму
                </button>
            </div>
        </form>
    @endif
</div>