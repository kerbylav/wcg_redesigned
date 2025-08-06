<!-- Mobile Menu Component -->
<div x-data="{ mobileMenuOpen: false }" 
     @keydown.escape.window="mobileMenuOpen = false"
     class="lg:hidden">
    
    <!-- Mobile Menu Button -->
    <button @click="mobileMenuOpen = !mobileMenuOpen"
            class="p-2 rounded-lg text-ink-600 dark:text-parchment-300 hover:bg-parchment-100 dark:hover:bg-ink-800 transition-colors duration-200"
            aria-label="Открыть меню"
            :aria-expanded="mobileMenuOpen">
        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Mobile Menu Overlay -->
    <div x-show="mobileMenuOpen" 
         x-cloak
         @click="mobileMenuOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-ink-900/50 dark:bg-ink-950/75 z-40 lg:hidden"></div>

    <!-- Mobile Menu Panel -->
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition:enter="transform transition ease-out duration-300"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transform transition ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full"
         @click.away="mobileMenuOpen = false"
         class="fixed inset-y-0 left-0 w-full max-w-xs bg-white dark:bg-ink-900 shadow-xl z-50 lg:hidden">
        
        <!-- Menu Header -->
        <div class="flex items-center justify-between p-4 border-b border-parchment-200 dark:border-ink-700">
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <svg class="w-8 h-8 text-quill-600 dark:text-quill-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l2 7h7l-5.5 4 2 7L12 16l-5.5 4 2-7L3 9h7l2-7z"/>
                </svg>
                <span class="text-xl font-bold text-ink-900 dark:text-parchment-100">Мастерская писателей</span>
            </a>
            <button @click="mobileMenuOpen = false"
                    class="p-2 rounded-lg text-ink-600 dark:text-parchment-300 hover:bg-parchment-100 dark:hover:bg-ink-800 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Menu Content -->
        <div class="overflow-y-auto h-full pb-20">
            <!-- User Section (if authenticated) -->
            @auth
                <div class="p-4 border-b border-parchment-200 dark:border-ink-700">
                    <div class="flex items-center space-x-3">
                        <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
                             alt="{{ Auth::user()->name }}" 
                             class="w-12 h-12 rounded-full border-2 border-quill-200 dark:border-quill-800">
                        <div>
                            <div class="font-semibold text-ink-900 dark:text-parchment-100">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-xs text-ink-500 dark:text-parchment-400">
                                {{ Auth::user()->email }}
                            </div>
                        </div>
                    </div>
                </div>
            @endauth

            <!-- Search Bar -->
            <div class="p-4 border-b border-parchment-200 dark:border-ink-700">
                <livewire:live-search />
            </div>

            <!-- Main Navigation -->
            <nav class="p-4 space-y-1">
                <a href="{{ route('home') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-ink-700 dark:text-parchment-200 hover:bg-parchment-50 dark:hover:bg-ink-800 transition-colors {{ request()->routeIs('home') ? 'bg-quill-50 dark:bg-quill-900/20 text-quill-700 dark:text-quill-300' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Главная</span>
                </a>
                
                <a href="{{ route('contests.index') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-ink-700 dark:text-parchment-200 hover:bg-parchment-50 dark:hover:bg-ink-800 transition-colors {{ request()->routeIs('contests.*') ? 'bg-quill-50 dark:bg-quill-900/20 text-quill-700 dark:text-quill-300' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    <span>Конкурсы</span>
                    <span class="ml-auto px-2 py-0.5 bg-contest-100 dark:bg-contest-900/20 text-contest-700 dark:text-contest-300 text-xs rounded-full">
                        24
                    </span>
                </a>
                
                <a href="{{ route('posts.index') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-ink-700 dark:text-parchment-200 hover:bg-parchment-50 dark:hover:bg-ink-800 transition-colors {{ request()->routeIs('posts.*') ? 'bg-quill-50 dark:bg-quill-900/20 text-quill-700 dark:text-quill-300' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>Произведения</span>
                </a>
                
                <a href="{{ route('community') }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-ink-700 dark:text-parchment-200 hover:bg-parchment-50 dark:hover:bg-ink-800 transition-colors {{ request()->routeIs('community') ? 'bg-quill-50 dark:bg-quill-900/20 text-quill-700 dark:text-quill-300' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Сообщество</span>
                </a>
            </nav>

            <!-- User Menu -->
            @auth
                <div class="p-4 border-t border-parchment-200 dark:border-ink-700">
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-ink-700 dark:text-parchment-200 hover:bg-parchment-50 dark:hover:bg-ink-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Личный кабинет</span>
                        </a>
                        
                        <a href="{{ route('my-posts') }}" 
                           class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-ink-700 dark:text-parchment-200 hover:bg-parchment-50 dark:hover:bg-ink-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Мои произведения</span>
                        </a>
                        
                        <a href="{{ route('settings') }}" 
                           class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-ink-700 dark:text-parchment-200 hover:bg-parchment-50 dark:hover:bg-ink-800 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Настройки</span>
                        </a>
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-error-700 dark:text-error-300 hover:bg-error-50 dark:hover:bg-error-900/20 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>Выйти</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="p-4 border-t border-parchment-200 dark:border-ink-700">
                    <div class="space-y-2">
                        <a href="{{ route('login') }}" 
                           class="block w-full btn-primary text-center">
                            Войти
                        </a>
                        <a href="{{ route('register') }}" 
                           class="block w-full btn-secondary text-center">
                            Зарегистрироваться
                        </a>
                    </div>
                </div>
            @endauth

            <!-- Settings Section -->
            <div class="p-4 border-t border-parchment-200 dark:border-ink-700">
                <div class="space-y-3">
                    <!-- Theme Toggle -->
                    <div>
                        <label class="text-xs font-semibold text-ink-500 dark:text-parchment-400 uppercase tracking-wider mb-2 block">
                            Тема оформления
                        </label>
                        <x-theme-toggle variant="inline" />
                    </div>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="p-4 border-t border-parchment-200 dark:border-ink-700">
                <div class="space-y-2">
                    <a href="{{ route('help') }}" class="block text-sm text-ink-600 dark:text-parchment-300 hover:text-quill-600 dark:hover:text-quill-400">
                        Помощь
                    </a>
                    <a href="{{ route('rules') }}" class="block text-sm text-ink-600 dark:text-parchment-300 hover:text-quill-600 dark:hover:text-quill-400">
                        Правила
                    </a>
                    <a href="{{ route('privacy') }}" class="block text-sm text-ink-600 dark:text-parchment-300 hover:text-quill-600 dark:hover:text-quill-400">
                        Конфиденциальность
                    </a>
                    <a href="{{ route('contact') }}" class="block text-sm text-ink-600 dark:text-parchment-300 hover:text-quill-600 dark:hover:text-quill-400">
                        Контакты
                    </a>
                </div>
                <div class="mt-4 text-xs text-ink-500 dark:text-parchment-400">
                    © 2024 Мастерская писателей. Все права защищены.
                </div>
            </div>
        </div>
    </div>
</div>