<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $metaDescription ?? 'Мастерская писателей - Творческое сообщество писателей. Участвуйте в конкурсах, делитесь произведениями, развивайтесь как автор.' }}">
    <meta name="keywords" content="{{ $metaKeywords ?? 'писатели, конкурсы, литература, творчество, проза, поэзия, рассказы, писательское сообщество' }}">
    <meta name="author" content="Мастерская писателей">
    
    <title>{{ $title ?? 'Мастерская писателей' }} - Творческое сообщество писателей</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
    <!-- Theme Initialization -->
    <script>
        // Apply theme before page renders to prevent flash
        (function() {
            const theme = localStorage.getItem('theme') || 'system';
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = theme === 'dark' || (theme === 'system' && systemDark);
            if (isDark) document.documentElement.classList.add('dark');
        })();
    </script>
</head>
<body class="min-h-screen bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 antialiased">
    <!-- Main Container -->
    <div x-data="{
        theme: localStorage.getItem('theme') || 'system',
        
        init() {
            this.applyTheme();
            this.$watch('theme', () => this.applyTheme());
        },
        
        applyTheme() {
            localStorage.setItem('theme', this.theme);
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = this.theme === 'dark' || (this.theme === 'system' && systemDark);
            
            if (isDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        },
        
        toggleTheme() {
            const themes = ['light', 'dark', 'system'];
            const current = themes.indexOf(this.theme);
            this.theme = themes[(current + 1) % 3];
        },
        
        isLight() {
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            return this.theme === 'light' || (this.theme === 'system' && !systemDark);
        },
        
        isDark() {
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            return this.theme === 'dark' || (this.theme === 'system' && systemDark);
        },
        
        isSystem() {
            return this.theme === 'system';
        }
    }" class="flex flex-col min-h-screen">
        
        <!-- Header with Glassmorphism Effect -->
        <header class="sticky top-0 z-50 w-full backdrop-blur-xl bg-white/70 dark:bg-gray-900/70 border-b border-white/20 dark:border-gray-800/50 shadow-lg shadow-gray-900/5 dark:shadow-gray-900/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                        <!-- Logo & Brand (Left) -->
                        <div class="flex items-center">
                            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                                <!-- Logo Icon with Modern Gradient -->
                                <div class="relative w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 p-[2px] group-hover:scale-105 transition-all duration-300">
                                    <div class="w-full h-full rounded-[14px] bg-white dark:bg-gray-900 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-transparent" fill="url(#logo-gradient)" viewBox="0 0 24 24">
                                            <defs>
                                                <linearGradient id="logo-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                                    <stop offset="0%" style="stop-color:rgb(59, 130, 246);stop-opacity:1" />
                                                    <stop offset="50%" style="stop-color:rgb(168, 85, 247);stop-opacity:1" />
                                                    <stop offset="100%" style="stop-color:rgb(236, 72, 153);stop-opacity:1" />
                                                </linearGradient>
                                            </defs>
                                            <path stroke="url(#logo-gradient)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Brand Name -->
                                <div class="hidden sm:block">
                                    <div class="text-xl font-black tracking-tight bg-gradient-to-r from-gray-900 to-gray-700 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">
                                        Мастерская писателей
                                    </div>
                                    <div class="text-[10px] uppercase tracking-[0.2em] text-gray-500 dark:text-gray-400 font-medium">
                                        Сообщество писателей
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <!-- Desktop Navigation (Center) -->
                        <div class="hidden lg:flex lg:items-center lg:space-x-8">
                            <a href="{{ route('home') }}" class="relative text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-xl hover:bg-white/50 dark:hover:bg-gray-800/50 {{ request()->routeIs('home') ? 'text-gray-900 dark:text-white bg-white/50 dark:bg-gray-800/50' : '' }}">
                                Главная
                            </a>
                            <a href="{{ route('contests.index') }}" class="relative text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-xl hover:bg-white/50 dark:hover:bg-gray-800/50 {{ request()->routeIs('contests.*') ? 'text-gray-900 dark:text-white bg-white/50 dark:bg-gray-800/50' : '' }}">
                                Конкурсы
                            </a>
                            <a href="{{ route('posts.index') }}" class="relative text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-xl hover:bg-white/50 dark:hover:bg-gray-800/50 {{ request()->routeIs('posts.*') ? 'text-gray-900 dark:text-white bg-white/50 dark:bg-gray-800/50' : '' }}">
                                Произведения
                            </a>
                            <a href="{{ route('community') }}" class="relative text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-4 py-2.5 text-sm font-medium transition-all duration-200 rounded-xl hover:bg-white/50 dark:hover:bg-gray-800/50 {{ request()->routeIs('community') ? 'text-gray-900 dark:text-white bg-white/50 dark:bg-gray-800/50' : '' }}">
                                Сообщество
                            </a>
                        </div>
                        
                        <!-- Right Section -->
                        <div class="flex items-center space-x-4">
                        <!-- Search Icon (desktop only) -->
                        <button class="hidden lg:block p-2.5 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-white/50 dark:hover:bg-gray-800/50 transition-all duration-200 hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                        
                        <!-- Theme Toggle -->
                        <div class="relative">
                            <button @click="toggleTheme()" 
                                    class="p-2.5 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-white/50 dark:hover:bg-gray-800/50 transition-all duration-200 hover:scale-105 hover:rotate-12"
                                    :aria-label="'Текущая тема: ' + theme">
                                <!-- Light Icon -->
                                <svg x-show="isLight()" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <!-- Dark Icon -->
                                <svg x-show="isDark()" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                </svg>
                                <!-- System Icon -->
                                <svg x-show="isSystem()" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </button>
                        </div>
                        
                        <!-- User Menu / Login -->
                        @auth
                            <div class="relative hidden lg:block" x-data="{ open: false }">
                                <button @click="open = !open" 
                                        class="flex items-center space-x-2 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                                    <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}" 
                                         alt="{{ auth()->user()->name }}" 
                                         class="w-8 h-8 rounded-full">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                
                                <!-- Dropdown Menu -->
                                <div x-show="open" 
                                     @click.away="open = false"
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute right-0 mt-2 w-48 rounded-xl bg-white dark:bg-gray-800 shadow-lg ring-1 ring-black ring-opacity-5 py-1"
                                     x-cloak>
                                    <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        Мой профиль
                                    </a>
                                    <a href="{{ route('settings') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        Настройки
                                    </a>
                                    <hr class="my-1 border-gray-200 dark:border-gray-700">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                            Выйти
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="hidden lg:flex items-center space-x-3">
                                <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white px-4 py-2 text-sm font-medium transition-all duration-200 rounded-xl hover:bg-white/50 dark:hover:bg-gray-800/50">
                                    Войти
                                </a>
                                <a href="{{ route('register') }}" class="relative px-5 py-2.5 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 overflow-hidden group">
                                    <span class="relative z-10">Регистрация</span>
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </a>
                                    Регистрация
                                </a>
                            </div>
                        @endauth
                        
                        <!-- Mobile Menu Button -->
                        <button class="lg:hidden p-2.5 rounded-xl text-gray-600 dark:text-gray-400 hover:bg-white/50 dark:hover:bg-gray-800/50 transition-all duration-200 hover:scale-105"
                                @click="$dispatch('mobile-menu-toggle')">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu with Glassmorphism -->
            <div x-data="{ open: false }"
                 @mobile-menu-toggle.window="open = !open"
                 x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-2"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="lg:hidden border-t border-white/20 dark:border-gray-800/50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl shadow-xl"
                 style="display: none;"
                 x-cloak>
                <div class="px-4 py-3 space-y-1">
                    <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 {{ request()->routeIs('home') ? 'bg-gray-100 dark:bg-gray-800' : '' }}">
                        Главная
                    </a>
                    <a href="{{ route('contests.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 {{ request()->routeIs('contests.*') ? 'bg-gray-100 dark:bg-gray-800' : '' }}">
                        Конкурсы
                    </a>
                    <a href="{{ route('posts.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 {{ request()->routeIs('posts.*') ? 'bg-gray-100 dark:bg-gray-800' : '' }}">
                        Произведения
                    </a>
                    <a href="{{ route('community') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 {{ request()->routeIs('community') ? 'bg-gray-100 dark:bg-gray-800' : '' }}">
                        Сообщество
                    </a>
                    
                    <hr class="my-2 border-gray-200 dark:border-gray-700">
                    
                    @auth
                        <a href="{{ route('profile') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                            Мой профиль
                        </a>
                        <a href="{{ route('settings') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                            Настройки
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                                Выйти
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                            Войти
                        </a>
                        <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-base font-medium bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                            Регистрация
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            {{ $slot }}
        </main>

        <!-- Footer with Modern Design -->
        <footer class="relative bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-950 border-t border-gray-200/50 dark:border-gray-800/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Brand Column -->
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xl font-bold text-gray-900 dark:text-white">Мастерская писателей</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Творческое сообщество</div>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 max-w-md">
                            Платформа для писателей, где каждый может найти вдохновение, поделиться творчеством и развивать свой талант.
                        </p>
                    </div>
                    
                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">
                            Быстрые ссылки
                        </h3>
                        <ul class="space-y-3">
                            <li><a href="{{ route('contests.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Конкурсы</a></li>
                            <li><a href="{{ route('posts.index') }}" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Произведения</a></li>
                            <li><a href="{{ route('community') }}" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Сообщество</a></li>
                            <li><a href="#" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Правила</a></li>
                        </ul>
                    </div>
                    
                    <!-- Support -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">
                            Поддержка
                        </h3>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Помощь</a></li>
                            <li><a href="#" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Контакты</a></li>
                            <li><a href="#" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">О проекте</a></li>
                            <li><a href="#" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Политика конфиденциальности</a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Bottom Bar -->
                <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <p class="text-gray-500 dark:text-gray-400 text-sm">
                            © 2024 Мастерская писателей. Все права защищены.
                        </p>
                        <div class="flex space-x-6 mt-4 md:mt-0">
                            <a href="#" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                                <span class="sr-only">Twitter</span>
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/>
                                </svg>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                                <span class="sr-only">GitHub</span>
                                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>