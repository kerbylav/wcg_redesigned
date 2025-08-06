@props([
    'variant' => 'button', // button, dropdown, inline
    'size' => 'md', // sm, md, lg
])

@php
$buttonSizes = [
    'sm' => 'p-1.5 text-sm',
    'md' => 'p-2',
    'lg' => 'p-3 text-lg',
];

$iconSizes = [
    'sm' => 'w-4 h-4',
    'md' => 'w-5 h-5', 
    'lg' => 'w-6 h-6',
];

$buttonSize = $buttonSizes[$size] ?? $buttonSizes['md'];
$iconSize = $iconSizes[$size] ?? $iconSizes['md'];
@endphp

@if($variant === 'button')
    <!-- Simple Toggle Button -->
    <button x-data="darkMode()"
            @click="toggleTheme()"
            class="{{ $buttonSize }} rounded-lg text-ink-600 dark:text-parchment-300 hover:bg-parchment-100 dark:hover:bg-ink-800 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:ring-offset-2 dark:focus:ring-offset-ink-900"
            :aria-label="getCurrentThemeLabel()"
            :title="getCurrentThemeLabel()">
        
        <!-- Light theme icon -->
        <svg x-show="getCurrentThemeIcon() === 'sun'" 
             class="{{ $iconSize }}" 
             fill="currentColor" 
             viewBox="0 0 24 24" 
             aria-hidden="true">
            <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.758 17.303a.75.75 0 00-1.061-1.06l-1.591 1.59a.75.75 0 001.06 1.061l1.591-1.59zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.697 7.757a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 00-1.061 1.06l1.59 1.591z"/>
        </svg>
        
        <!-- Dark theme icon -->
        <svg x-show="getCurrentThemeIcon() === 'moon'" 
             x-cloak 
             class="{{ $iconSize }}" 
             fill="currentColor" 
             viewBox="0 0 24 24" 
             aria-hidden="true">
            <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd"/>
        </svg>
    </button>
    
@elseif($variant === 'dropdown')
    <!-- Advanced Dropdown Toggle -->
    <div x-data="darkMode()">
        <x-dropdown align="right" width="56">
            <x-slot name="trigger">
                <button class="{{ $buttonSize }} rounded-lg text-ink-600 dark:text-parchment-300 hover:bg-parchment-100 dark:hover:bg-ink-800 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:ring-offset-2 dark:focus:ring-offset-ink-900"
                        :aria-label="getCurrentThemeLabel()"
                        :title="getCurrentThemeLabel()">
                    
                    <!-- Current theme icon -->
                    <svg x-show="getCurrentThemeIcon() === 'sun'" 
                         class="{{ $iconSize }}" 
                         fill="currentColor" 
                         viewBox="0 0 24 24">
                        <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.758 17.303a.75.75 0 00-1.061-1.06l-1.591 1.59a.75.75 0 001.06 1.061l1.591-1.59zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.697 7.757a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 00-1.061 1.06l1.59 1.591z"/>
                    </svg>
                    
                    <svg x-show="getCurrentThemeIcon() === 'moon'" 
                         x-cloak 
                         class="{{ $iconSize }}" 
                         fill="currentColor" 
                         viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </x-slot>

            <x-slot name="content">
                <div class="py-1">
                <!-- Light Theme -->
                <button @click="setTheme('light')" 
                        :class="theme === 'light' ? 'bg-parchment-100 dark:bg-ink-700' : ''"
                        class="flex items-center w-full px-4 py-2 text-sm text-ink-700 dark:text-parchment-200 hover:bg-parchment-100 dark:hover:bg-ink-800 transition-colors">
                    <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.758 17.303a.75.75 0 00-1.061-1.06l-1.591 1.59a.75.75 0 001.06 1.061l1.591-1.59zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.697 7.757a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 00-1.061 1.06l1.59 1.591z"/>
                    </svg>
                    <div class="flex items-center justify-between flex-1">
                        <span>Светлая тема</span>
                        <svg x-show="theme === 'light'" class="w-4 h-4 text-success-600 ml-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                </button>
                
                <!-- Dark Theme -->
                <button @click="setTheme('dark')"
                        :class="theme === 'dark' ? 'bg-parchment-100 dark:bg-ink-700' : ''"
                        class="flex items-center w-full px-4 py-2 text-sm text-ink-700 dark:text-parchment-200 hover:bg-parchment-100 dark:hover:bg-ink-800 transition-colors">
                    <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd"/>
                    </svg>
                    <div class="flex items-center justify-between flex-1">
                        <span>Тёмная тема</span>
                        <svg x-show="theme === 'dark'" class="w-4 h-4 text-success-600 ml-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                </button>
                
                <!-- System Theme -->
                <button @click="setTheme('system')"
                        :class="theme === 'system' ? 'bg-parchment-100 dark:bg-ink-700' : ''"
                        class="flex items-center w-full px-4 py-2 text-sm text-ink-700 dark:text-parchment-200 hover:bg-parchment-100 dark:hover:bg-ink-800 transition-colors">
                    <svg class="w-4 h-4 mr-3" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M2 4.5A2.5 2.5 0 0 1 4.5 2h15A2.5 2.5 0 0 1 22 4.5v15a2.5 2.5 0 0 1-2.5 2.5h-15A2.5 2.5 0 0 1 2 19.5v-15Zm2.5-.5a.5.5 0 0 0-.5.5v15a.5.5 0 0 0 .5.5h15a.5.5 0 0 0 .5-.5v-15a.5.5 0 0 0-.5-.5h-15Z" clip-rule="evenodd"/>
                        <path d="M6 5h4v4H6V5ZM6 15h4v4H6v-4Z"/>
                    </svg>
                    <div class="flex items-center justify-between flex-1">
                        <div>
                            <span>Системная тема</span>
                            <div class="text-xs text-ink-500 dark:text-parchment-400" x-show="theme === 'system'">
                                <span x-text="systemPrefersDark ? 'Сейчас: тёмная' : 'Сейчас: светлая'"></span>
                            </div>
                        </div>
                        <svg x-show="theme === 'system'" class="w-4 h-4 text-success-600 ml-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                </button>
                </div>
            </x-slot>
        </x-dropdown>
    </div>
    
@else
    <!-- Inline Toggle -->
    <div x-data="darkMode()" class="flex items-center space-x-3">
        <span class="text-sm font-medium text-ink-700 dark:text-parchment-200">Тема:</span>
        <div class="flex items-center bg-parchment-100 dark:bg-ink-800 rounded-lg p-1" role="tablist">
            <button @click="setTheme('light')"
                    :class="{ 'bg-white dark:bg-ink-700 shadow-sm': theme === 'light' }"
                    class="flex items-center px-3 py-1 rounded-md text-sm font-medium transition-all duration-200 text-ink-700 dark:text-parchment-200"
                    role="tab">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.758 17.303a.75.75 0 00-1.061-1.06l-1.591 1.59a.75.75 0 001.06 1.061l1.591-1.59zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.697 7.757a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 00-1.061 1.06l1.59 1.591z"/>
                </svg>
                Светлая
            </button>
            <button @click="setTheme('dark')"
                    :class="{ 'bg-white dark:bg-ink-700 shadow-sm': theme === 'dark' }"
                    class="flex items-center px-3 py-1 rounded-md text-sm font-medium transition-all duration-200 text-ink-700 dark:text-parchment-200"
                    role="tab">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd"/>
                </svg>
                Тёмная
            </button>
            <button @click="setTheme('system')"
                    :class="{ 'bg-white dark:bg-ink-700 shadow-sm': theme === 'system' }"
                    class="flex items-center px-3 py-1 rounded-md text-sm font-medium transition-all duration-200 text-ink-700 dark:text-parchment-200"
                    role="tab">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M2 4.5A2.5 2.5 0 0 1 4.5 2h15A2.5 2.5 0 0 1 22 4.5v15a2.5 2.5 0 0 1-2.5 2.5h-15A2.5 2.5 0 0 1 2 19.5v-15Zm2.5-.5a.5.5 0 0 0-.5.5v15a.5.5 0 0 0 .5.5h15a.5.5 0 0 0 .5-.5v-15a.5.5 0 0 0-.5-.5h-15Z" clip-rule="evenodd"/><path d="M6 5h4v4H6V5ZM6 15h4v4H6v-4Z"/>
                </svg>
                Авто
            </button>
        </div>
    </div>
@endif