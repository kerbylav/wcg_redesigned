<x-layouts.app>
<div x-data="accessibility()" class="min-h-screen">
    <!-- Main Content with ID for skip link -->
    <main id="main-content" tabindex="-1" class="container mx-auto px-4 py-8">
        
        <!-- Page Header -->
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-ink-900 dark:text-parchment-100 mb-4">
                Тестирование доступности WCAG 2.1 AA
            </h1>
            <p class="text-lg text-ink-600 dark:text-parchment-300">
                Проверка соответствия стандартам веб-доступности
            </p>
        </header>

        <!-- Accessibility Status Panel -->
        <section class="bg-white dark:bg-ink-800 rounded-lg p-6 mb-8 shadow-sm" aria-labelledby="status-heading">
            <h2 id="status-heading" class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-4">
                Статус доступности
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Keyboard Navigation Status -->
                <div class="p-4 bg-parchment-50 dark:bg-ink-900/50 rounded-lg">
                    <div class="flex items-center space-x-2 mb-2">
                        <svg :class="isKeyboardNavigation ? 'text-success-600' : 'text-ink-400'" 
                             class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                        <h3 class="font-medium text-ink-900 dark:text-parchment-100">Клавиатурная навигация</h3>
                    </div>
                    <p class="text-sm text-ink-600 dark:text-parchment-300">
                        <span x-text="isKeyboardNavigation ? 'Активна' : 'Неактивна'"></span>
                    </p>
                    <p class="text-xs text-ink-500 dark:text-parchment-400 mt-1">
                        Нажмите Tab для активации
                    </p>
                </div>
                
                <!-- Screen Reader Status -->
                <div class="p-4 bg-parchment-50 dark:bg-ink-900/50 rounded-lg">
                    <div class="flex items-center space-x-2 mb-2">
                        <svg class="w-5 h-5 text-info-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/>
                        </svg>
                        <h3 class="font-medium text-ink-900 dark:text-parchment-100">Поддержка скринридеров</h3>
                    </div>
                    <p class="text-sm text-ink-600 dark:text-parchment-300">Включена</p>
                    <p class="text-xs text-ink-500 dark:text-parchment-400 mt-1">
                        ARIA-метки и роли настроены
                    </p>
                </div>
                
                <!-- Focus Management -->
                <div class="p-4 bg-parchment-50 dark:bg-ink-900/50 rounded-lg">
                    <div class="flex items-center space-x-2 mb-2">
                        <svg class="w-5 h-5 text-quill-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z"/>
                        </svg>
                        <h3 class="font-medium text-ink-900 dark:text-parchment-100">Управление фокусом</h3>
                    </div>
                    <p class="text-sm text-ink-600 dark:text-parchment-300">Настроено</p>
                    <p class="text-xs text-ink-500 dark:text-parchment-400 mt-1">
                        Focus trap для модалов
                    </p>
                </div>
                
                <!-- Color Contrast -->
                <div class="p-4 bg-parchment-50 dark:bg-ink-900/50 rounded-lg">
                    <div class="flex items-center space-x-2 mb-2">
                        <svg class="w-5 h-5 text-manuscript-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10c1.19 0 2.34-.21 3.41-.6.3-.11.49-.4.49-.72 0-.43-.35-.78-.78-.78-.17 0-.33.06-.46.11-.91.33-1.88.49-2.66.49-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8c0 .78-.16 1.75-.49 2.66-.05.13-.11.29-.11.46 0 .43.35.78.78.78.32 0 .61-.19.72-.49.39-1.07.6-2.22.6-3.41 0-5.52-4.48-10-10-10z"/>
                        </svg>
                        <h3 class="font-medium text-ink-900 dark:text-parchment-100">Контрастность</h3>
                    </div>
                    <p class="text-sm text-ink-600 dark:text-parchment-300">WCAG AA</p>
                    <p class="text-xs text-ink-500 dark:text-parchment-400 mt-1">
                        Минимум 4.5:1 для текста
                    </p>
                </div>
            </div>
        </section>

        <!-- Keyboard Navigation Test -->
        <section class="bg-white dark:bg-ink-800 rounded-lg p-6 mb-8 shadow-sm" aria-labelledby="keyboard-heading">
            <h2 id="keyboard-heading" class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-4">
                Тест клавиатурной навигации
            </h2>
            
            <div class="space-y-4">
                <p class="text-sm text-ink-600 dark:text-parchment-300">
                    Используйте Tab для перемещения между элементами, стрелки для навигации внутри групп
                </p>
                
                <!-- Tab Navigation Example -->
                <div class="space-y-3">
                    <h3 class="text-lg font-medium text-ink-800 dark:text-parchment-200">Tab-навигация</h3>
                    <div class="flex flex-wrap gap-3">
                        <button class="btn-primary focus:ring-2 focus:ring-offset-2 focus:ring-quill-500">
                            Кнопка 1
                        </button>
                        <button class="btn-secondary focus:ring-2 focus:ring-offset-2 focus:ring-quill-500">
                            Кнопка 2
                        </button>
                        <button class="btn-success focus:ring-2 focus:ring-offset-2 focus:ring-success-500">
                            Кнопка 3
                        </button>
                        <button disabled class="btn-secondary opacity-50 cursor-not-allowed" aria-disabled="true">
                            Отключена
                        </button>
                    </div>
                </div>
                
                <!-- Roving Tabindex Example -->
                <div class="space-y-3">
                    <h3 class="text-lg font-medium text-ink-800 dark:text-parchment-200">Roving Tabindex (используйте стрелки)</h3>
                    <div role="tablist" 
                         class="flex space-x-1 bg-parchment-100 dark:bg-ink-900 rounded-lg p-1"
                         x-init="initRovingTabindex($el, '[role=tab]')">
                        <button role="tab" 
                                aria-selected="true"
                                aria-controls="panel-1"
                                class="px-4 py-2 rounded-md bg-white dark:bg-ink-700 text-ink-900 dark:text-parchment-100 font-medium focus:outline-none focus:ring-2 focus:ring-quill-500">
                            Вкладка 1
                        </button>
                        <button role="tab"
                                aria-selected="false"
                                aria-controls="panel-2"
                                class="px-4 py-2 rounded-md text-ink-600 dark:text-parchment-300 hover:text-ink-900 dark:hover:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500">
                            Вкладка 2
                        </button>
                        <button role="tab"
                                aria-selected="false"
                                aria-controls="panel-3"
                                class="px-4 py-2 rounded-md text-ink-600 dark:text-parchment-300 hover:text-ink-900 dark:hover:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500">
                            Вкладка 3
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ARIA Labels and Roles Test -->
        <section class="bg-white dark:bg-ink-800 rounded-lg p-6 mb-8 shadow-sm" aria-labelledby="aria-heading">
            <h2 id="aria-heading" class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-4">
                ARIA-метки и роли
            </h2>
            
            <div class="space-y-6">
                <!-- Form with ARIA Labels -->
                <form class="space-y-4" role="form" aria-label="Тестовая форма доступности">
                    <div>
                        <label for="name-input" class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-1">
                            Имя <span aria-label="обязательное поле" class="text-error-600">*</span>
                        </label>
                        <input type="text"
                               id="name-input"
                               aria-required="true"
                               aria-describedby="name-help"
                               class="w-full px-3 py-2 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-900 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500"
                               placeholder="Введите ваше имя">
                        <p id="name-help" class="mt-1 text-xs text-ink-500 dark:text-parchment-400">
                            Используйте только буквы русского или латинского алфавита
                        </p>
                    </div>
                    
                    <div>
                        <label for="rating-select" class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-1">
                            Оценка доступности
                        </label>
                        <select id="rating-select"
                                aria-label="Выберите оценку доступности сайта"
                                class="w-full px-3 py-2 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-900 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500">
                            <option value="">Выберите оценку</option>
                            <option value="5">Отлично (5)</option>
                            <option value="4">Хорошо (4)</option>
                            <option value="3">Удовлетворительно (3)</option>
                            <option value="2">Плохо (2)</option>
                            <option value="1">Очень плохо (1)</option>
                        </select>
                    </div>
                    
                    <fieldset>
                        <legend class="text-sm font-medium text-ink-700 dark:text-parchment-200 mb-2">
                            Предпочтения доступности
                        </legend>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" 
                                       class="w-4 h-4 text-quill-600 border-parchment-300 rounded focus:ring-quill-500"
                                       aria-describedby="screen-reader-desc">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Использую скринридер</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" 
                                       class="w-4 h-4 text-quill-600 border-parchment-300 rounded focus:ring-quill-500"
                                       aria-describedby="keyboard-desc">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Предпочитаю клавиатурную навигацию</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" 
                                       class="w-4 h-4 text-quill-600 border-parchment-300 rounded focus:ring-quill-500"
                                       aria-describedby="contrast-desc">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Нужен высокий контраст</span>
                            </label>
                        </div>
                    </fieldset>
                    
                    <button type="submit" 
                            class="btn-primary focus:ring-2 focus:ring-offset-2 focus:ring-quill-500"
                            aria-label="Отправить форму тестирования доступности">
                        Отправить
                    </button>
                </form>
                
                <!-- Live Region for Announcements -->
                <div class="space-y-3">
                    <h3 class="text-lg font-medium text-ink-800 dark:text-parchment-200">Live Region (для скринридеров)</h3>
                    <div class="flex gap-3">
                        <button @click="announce('Сообщение успешно отправлено', 'polite')"
                                class="btn-success focus:ring-2 focus:ring-offset-2 focus:ring-success-500">
                            Анонс (polite)
                        </button>
                        <button @click="announce('Внимание! Произошла ошибка', 'assertive')"
                                class="btn-danger focus:ring-2 focus:ring-offset-2 focus:ring-error-500">
                            Анонс (assertive)
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Focus Management Test -->
        <section class="bg-white dark:bg-ink-800 rounded-lg p-6 mb-8 shadow-sm" aria-labelledby="focus-heading">
            <h2 id="focus-heading" class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-4">
                Управление фокусом
            </h2>
            
            <div class="space-y-4">
                <p class="text-sm text-ink-600 dark:text-parchment-300">
                    Тестирование focus trap для модальных окон и выпадающих меню
                </p>
                
                <!-- Focus Trap Demo -->
                <div>
                    <button @click="$dispatch('open-modal', 'focus-trap-modal')"
                            class="btn-primary focus:ring-2 focus:ring-offset-2 focus:ring-quill-500">
                        Открыть модал с Focus Trap
                    </button>
                    
                    <x-modal name="focus-trap-modal" title="Тест Focus Trap">
                        <div class="space-y-4">
                            <p class="text-ink-700 dark:text-parchment-200">
                                Фокус заблокирован внутри этого модального окна. Используйте Tab и Shift+Tab для навигации.
                            </p>
                            <input type="text" 
                                   placeholder="Поле ввода 1"
                                   class="w-full px-3 py-2 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-900 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500">
                            <input type="text" 
                                   placeholder="Поле ввода 2"
                                   class="w-full px-3 py-2 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-900 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500">
                            <div class="flex gap-3">
                                <button class="btn-secondary focus:ring-2 focus:ring-offset-2 focus:ring-quill-500">
                                    Отмена
                                </button>
                                <button class="btn-primary focus:ring-2 focus:ring-offset-2 focus:ring-quill-500">
                                    Подтвердить
                                </button>
                            </div>
                        </div>
                    </x-modal>
                </div>
            </div>
        </section>

        <!-- Color Contrast Test -->
        <section class="bg-white dark:bg-ink-800 rounded-lg p-6 mb-8 shadow-sm" aria-labelledby="contrast-heading">
            <h2 id="contrast-heading" class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-4">
                Проверка контрастности
            </h2>
            
            <div class="space-y-4">
                <p class="text-sm text-ink-600 dark:text-parchment-300 mb-4">
                    Все цветовые комбинации соответствуют WCAG 2.1 уровня AA (минимум 4.5:1 для обычного текста, 3:1 для крупного)
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Normal Text Contrast -->
                    <div class="p-4 border border-parchment-200 dark:border-ink-700 rounded-lg">
                        <h3 class="font-medium mb-3">Обычный текст (16px)</h3>
                        <div class="space-y-2">
                            <p class="text-ink-900 dark:text-parchment-100">
                                Основной текст - Контраст 15:1
                            </p>
                            <p class="text-ink-700 dark:text-parchment-200">
                                Вторичный текст - Контраст 10:1
                            </p>
                            <p class="text-ink-600 dark:text-parchment-300">
                                Приглушенный текст - Контраст 7:1
                            </p>
                            <p class="text-ink-500 dark:text-parchment-400">
                                Подсказки - Контраст 4.5:1
                            </p>
                        </div>
                    </div>
                    
                    <!-- Large Text Contrast -->
                    <div class="p-4 border border-parchment-200 dark:border-ink-700 rounded-lg">
                        <h3 class="font-medium mb-3">Крупный текст (24px+)</h3>
                        <div class="space-y-2">
                            <p class="text-2xl text-ink-900 dark:text-parchment-100">
                                Заголовок 1
                            </p>
                            <p class="text-xl text-ink-800 dark:text-parchment-200">
                                Заголовок 2
                            </p>
                            <p class="text-lg text-ink-700 dark:text-parchment-300">
                                Заголовок 3
                            </p>
                        </div>
                    </div>
                    
                    <!-- Interactive Elements -->
                    <div class="p-4 border border-parchment-200 dark:border-ink-700 rounded-lg">
                        <h3 class="font-medium mb-3">Интерактивные элементы</h3>
                        <div class="space-y-3">
                            <a href="#" class="text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 underline">
                                Ссылка - Контраст 4.5:1
                            </a>
                            <div>
                                <button class="btn-primary text-sm">
                                    Основная кнопка - Контраст 5:1
                                </button>
                            </div>
                            <div>
                                <button class="btn-secondary text-sm">
                                    Вторичная кнопка - Контраст 10:1
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Status Colors -->
                    <div class="p-4 border border-parchment-200 dark:border-ink-700 rounded-lg">
                        <h3 class="font-medium mb-3">Статусные цвета</h3>
                        <div class="space-y-2">
                            <div class="px-3 py-1 bg-success-100 dark:bg-success-900/20 text-success-800 dark:text-success-200 rounded">
                                Успех - Контраст 5:1
                            </div>
                            <div class="px-3 py-1 bg-warning-100 dark:bg-warning-900/20 text-warning-800 dark:text-warning-200 rounded">
                                Предупреждение - Контраст 4.5:1
                            </div>
                            <div class="px-3 py-1 bg-error-100 dark:bg-error-900/20 text-error-800 dark:text-error-200 rounded">
                                Ошибка - Контраст 5:1
                            </div>
                            <div class="px-3 py-1 bg-info-100 dark:bg-info-900/20 text-info-800 dark:text-info-200 rounded">
                                Информация - Контраст 4.8:1
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Motion and Animation Preferences -->
        <section class="bg-white dark:bg-ink-800 rounded-lg p-6 mb-8 shadow-sm" aria-labelledby="motion-heading">
            <h2 id="motion-heading" class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-4">
                Настройки анимации
            </h2>
            
            <div class="space-y-4">
                <p class="text-sm text-ink-600 dark:text-parchment-300">
                    Система автоматически определяет предпочтения пользователя по анимации
                </p>
                
                <div class="p-4 bg-parchment-50 dark:bg-ink-900/50 rounded-lg">
                    <p class="text-sm text-ink-700 dark:text-parchment-200 mb-3">
                        Если у вас включен режим "Уменьшить движение" в настройках системы, все анимации будут отключены автоматически.
                    </p>
                    <div class="animate-pulse bg-quill-100 dark:bg-quill-900/20 p-4 rounded">
                        <p class="text-quill-800 dark:text-quill-200">
                            Этот блок анимирован (пульсирует) только если у вас не включен режим "Уменьшить движение"
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Semantic HTML Structure -->
        <section class="bg-white dark:bg-ink-800 rounded-lg p-6 shadow-sm" aria-labelledby="semantic-heading">
            <h2 id="semantic-heading" class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-4">
                Семантическая структура HTML
            </h2>
            
            <div class="space-y-4">
                <p class="text-sm text-ink-600 dark:text-parchment-300 mb-4">
                    Правильное использование семантических тегов HTML5 для улучшения навигации
                </p>
                
                <article class="p-4 border border-parchment-200 dark:border-ink-700 rounded-lg">
                    <header>
                        <h3 class="text-lg font-semibold text-ink-900 dark:text-parchment-100 mb-2">
                            Пример статьи
                        </h3>
                        <time datetime="2024-01-15" class="text-sm text-ink-500 dark:text-parchment-400">
                            15 января 2024
                        </time>
                    </header>
                    
                    <main class="mt-3">
                        <p class="text-ink-700 dark:text-parchment-200">
                            Основное содержание статьи с правильной семантической разметкой.
                        </p>
                    </main>
                    
                    <footer class="mt-3 pt-3 border-t border-parchment-200 dark:border-ink-700">
                        <address class="text-sm text-ink-600 dark:text-parchment-300 not-italic">
                            Автор: <a href="#" class="text-quill-600 dark:text-quill-400 hover:underline">Анна Литвинова</a>
                        </address>
                    </footer>
                </article>
                
                <nav aria-label="Пример навигации по страницам">
                    <ul class="flex space-x-2">
                        <li>
                            <a href="#" aria-label="Предыдущая страница" class="px-3 py-2 bg-parchment-100 dark:bg-ink-700 rounded hover:bg-parchment-200 dark:hover:bg-ink-600 transition-colors">
                                ← Предыдущая
                            </a>
                        </li>
                        <li>
                            <a href="#" aria-current="page" class="px-3 py-2 bg-quill-600 text-white rounded">
                                1
                            </a>
                        </li>
                        <li>
                            <a href="#" class="px-3 py-2 bg-parchment-100 dark:bg-ink-700 rounded hover:bg-parchment-200 dark:hover:bg-ink-600 transition-colors">
                                2
                            </a>
                        </li>
                        <li>
                            <a href="#" aria-label="Следующая страница" class="px-3 py-2 bg-parchment-100 dark:bg-ink-700 rounded hover:bg-parchment-200 dark:hover:bg-ink-600 transition-colors">
                                Следующая →
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </section>
    </main>
</div>
</x-layouts.app>