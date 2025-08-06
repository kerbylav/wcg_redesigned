<x-layouts.app>
<div class="min-h-screen">
    <!-- Responsive Indicator -->
    <div class="fixed top-20 right-4 z-50 bg-white dark:bg-ink-800 rounded-lg shadow-lg p-3 border border-parchment-200 dark:border-ink-700">
        <div class="text-xs font-mono">
            <div class="block xs:hidden text-error-600">XS: &lt;384px</div>
            <div class="hidden xs:block sm:hidden text-warning-600">SM: 384-512px</div>
            <div class="hidden sm:block md:hidden text-info-600">MD: 512-768px</div>
            <div class="hidden md:block lg:hidden text-success-600">LG: 768-1024px</div>
            <div class="hidden lg:block xl:hidden text-quill-600">XL: 1024-1280px</div>
            <div class="hidden xl:block 2xl:hidden text-manuscript-600">2XL: 1280-1536px</div>
            <div class="hidden 2xl:block text-contest-600">3XL: 1536px+</div>
        </div>
        <div class="mt-2 text-xs text-ink-600 dark:text-parchment-300">
            <span id="viewport-size"></span>
        </div>
    </div>

    <!-- Hero Section Responsive Test -->
    <section class="bg-gradient-to-br from-parchment-50 via-white to-quill-50 dark:from-ink-900 dark:via-ink-800 dark:to-ink-900">
        <div class="container mx-auto px-4 xs:px-6 sm:px-8 py-8 sm:py-12 lg:py-16">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-2xl xs:text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-ink-900 dark:text-parchment-100 leading-tight mb-4 sm:mb-6">
                    Адаптивный дизайн
                    <span class="block text-lg xs:text-xl sm:text-2xl md:text-3xl lg:text-4xl text-quill-600 dark:text-quill-400 mt-2">
                        Тестирование на всех устройствах
                    </span>
                </h1>
                <p class="text-sm xs:text-base sm:text-lg md:text-xl text-ink-600 dark:text-parchment-300 mb-6 sm:mb-8 px-4 sm:px-0">
                    Проверка адаптивности компонентов Мастерская писателей на различных разрешениях экрана
                </p>
                
                <!-- Button Group - Responsive -->
                <div class="flex flex-col xs:flex-row gap-3 xs:gap-4 justify-center items-center">
                    <button class="w-full xs:w-auto btn-primary px-4 xs:px-6 py-2 xs:py-3 text-sm xs:text-base">
                        Основная кнопка
                    </button>
                    <button class="w-full xs:w-auto btn-secondary px-4 xs:px-6 py-2 xs:py-3 text-sm xs:text-base">
                        Вторичная кнопка
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Grid Layout Test -->
    <section class="py-8 sm:py-12 bg-white dark:bg-ink-900">
        <div class="container mx-auto px-4 xs:px-6 sm:px-8">
            <h2 class="text-xl xs:text-2xl sm:text-3xl font-bold text-ink-900 dark:text-parchment-100 mb-6 sm:mb-8">
                Сеточная система
            </h2>
            
            <!-- Responsive Grid -->
            <div class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @for($i = 1; $i <= 8; $i++)
                    <div class="bg-parchment-50 dark:bg-ink-800 rounded-lg p-4 sm:p-6 border border-parchment-200 dark:border-ink-700">
                        <div class="text-center">
                            <div class="text-2xl sm:text-3xl font-bold text-quill-600 dark:text-quill-400 mb-2">
                                {{ $i }}
                            </div>
                            <div class="text-xs xs:text-sm text-ink-600 dark:text-parchment-300">
                                Карточка #{{ $i }}
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- Card Components Test -->
    <section class="py-8 sm:py-12 bg-parchment-50 dark:bg-ink-800/50">
        <div class="container mx-auto px-4 xs:px-6 sm:px-8">
            <h2 class="text-xl xs:text-2xl sm:text-3xl font-bold text-ink-900 dark:text-parchment-100 mb-6 sm:mb-8">
                Адаптивные карточки
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
                <!-- Contest Card - Mobile Optimized -->
                <div class="bg-white dark:bg-ink-800 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <div class="aspect-video bg-gradient-to-br from-contest-400 to-contest-600 relative">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-16 h-16 sm:w-20 sm:h-20 text-white/50" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M5 3a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2H5zm2 4h10v2H7V7zm0 4h10v2H7v-2zm0 4h7v2H7v-2z"/>
                            </svg>
                        </div>
                        <div class="absolute top-2 right-2">
                            <span class="px-2 py-1 bg-contest-600 text-white text-xs rounded">
                                Активный
                            </span>
                        </div>
                    </div>
                    <div class="p-4 sm:p-6">
                        <h3 class="text-lg sm:text-xl font-bold text-ink-900 dark:text-parchment-100 mb-2">
                            Зимний конкурс 2024
                        </h3>
                        <p class="text-sm sm:text-base text-ink-600 dark:text-parchment-300 mb-4 line-clamp-2">
                            Литературный конкурс на тему зимних историй и новогодних чудес
                        </p>
                        
                        <!-- Mobile-Friendly Stats -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="text-center p-2 bg-parchment-50 dark:bg-ink-900/50 rounded">
                                <div class="text-xs text-ink-500 dark:text-parchment-400">Участников</div>
                                <div class="text-lg font-bold text-ink-900 dark:text-parchment-100">142</div>
                            </div>
                            <div class="text-center p-2 bg-parchment-50 dark:bg-ink-900/50 rounded">
                                <div class="text-xs text-ink-500 dark:text-parchment-400">Дней осталось</div>
                                <div class="text-lg font-bold text-contest-600 dark:text-contest-400">15</div>
                            </div>
                        </div>
                        
                        <button class="w-full btn-primary text-sm py-2">
                            Участвовать
                        </button>
                    </div>
                </div>

                <!-- Author Card - Mobile Optimized -->
                <div class="bg-white dark:bg-ink-800 rounded-lg p-4 sm:p-6 shadow-sm">
                    <div class="flex flex-col xs:flex-row items-center xs:items-start space-y-4 xs:space-y-0 xs:space-x-4">
                        <img src="https://images.unsplash.com/photo-1494790108739-4cd0ff258b3f?w=100&h=100&fit=crop&crop=face" 
                             alt="Author" 
                             class="w-20 h-20 xs:w-16 xs:h-16 rounded-full border-2 border-quill-200 dark:border-quill-800">
                        <div class="text-center xs:text-left flex-1">
                            <h3 class="text-lg font-semibold text-ink-900 dark:text-parchment-100">
                                Анна Литвинова
                            </h3>
                            <p class="text-sm text-ink-600 dark:text-parchment-300 mb-2">
                                Писатель, поэт
                            </p>
                            <div class="flex flex-wrap justify-center xs:justify-start gap-2 text-xs">
                                <span class="px-2 py-1 bg-parchment-100 dark:bg-ink-700 rounded">
                                    <span class="font-bold">24</span> произведения
                                </span>
                                <span class="px-2 py-1 bg-parchment-100 dark:bg-ink-700 rounded">
                                    <span class="font-bold">1.2k</span> читателей
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <button class="flex-1 btn-primary text-xs xs:text-sm py-2">
                            Подписаться
                        </button>
                        <button class="flex-1 btn-secondary text-xs xs:text-sm py-2">
                            Читать
                        </button>
                    </div>
                </div>

                <!-- Stats Card - Mobile Optimized -->
                <div class="bg-gradient-to-br from-quill-500 to-quill-700 rounded-lg p-4 sm:p-6 text-white">
                    <h3 class="text-lg sm:text-xl font-bold mb-4">
                        Статистика платформы
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm opacity-90">Авторов</span>
                            <span class="text-xl sm:text-2xl font-bold">12,847</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm opacity-90">Произведений</span>
                            <span class="text-xl sm:text-2xl font-bold">54,231</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm opacity-90">Читателей</span>
                            <span class="text-xl sm:text-2xl font-bold">128K</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Navigation Test -->
    <section class="py-8 sm:py-12 bg-white dark:bg-ink-900">
        <div class="container mx-auto px-4 xs:px-6 sm:px-8">
            <h2 class="text-xl xs:text-2xl sm:text-3xl font-bold text-ink-900 dark:text-parchment-100 mb-6 sm:mb-8">
                Навигация
            </h2>
            
            <!-- Mobile Navigation Demo -->
            <div class="bg-parchment-50 dark:bg-ink-800 rounded-lg p-4 mb-6">
                <div class="lg:hidden">
                    <h3 class="text-sm font-semibold text-ink-600 dark:text-parchment-300 mb-3">
                        Мобильная навигация (видима только на мобильных устройствах)
                    </h3>
                    <nav class="space-y-2">
                        <a href="#" class="block px-4 py-2 bg-white dark:bg-ink-700 rounded-lg text-ink-900 dark:text-parchment-100 hover:bg-quill-50 dark:hover:bg-ink-600 transition-colors">
                            🏠 Главная
                        </a>
                        <a href="#" class="block px-4 py-2 bg-white dark:bg-ink-700 rounded-lg text-ink-900 dark:text-parchment-100 hover:bg-quill-50 dark:hover:bg-ink-600 transition-colors">
                            🏆 Конкурсы
                        </a>
                        <a href="#" class="block px-4 py-2 bg-white dark:bg-ink-700 rounded-lg text-ink-900 dark:text-parchment-100 hover:bg-quill-50 dark:hover:bg-ink-600 transition-colors">
                            📚 Произведения
                        </a>
                        <a href="#" class="block px-4 py-2 bg-white dark:bg-ink-700 rounded-lg text-ink-900 dark:text-parchment-100 hover:bg-quill-50 dark:hover:bg-ink-600 transition-colors">
                            👥 Сообщество
                        </a>
                    </nav>
                </div>
                
                <div class="hidden lg:block">
                    <h3 class="text-sm font-semibold text-ink-600 dark:text-parchment-300 mb-3">
                        Десктопная навигация (видима только на больших экранах)
                    </h3>
                    <nav class="flex space-x-6">
                        <a href="#" class="text-ink-700 dark:text-parchment-200 hover:text-quill-600 dark:hover:text-quill-400 transition-colors">
                            Главная
                        </a>
                        <a href="#" class="text-ink-700 dark:text-parchment-200 hover:text-quill-600 dark:hover:text-quill-400 transition-colors">
                            Конкурсы
                        </a>
                        <a href="#" class="text-ink-700 dark:text-parchment-200 hover:text-quill-600 dark:hover:text-quill-400 transition-colors">
                            Произведения
                        </a>
                        <a href="#" class="text-ink-700 dark:text-parchment-200 hover:text-quill-600 dark:hover:text-quill-400 transition-colors">
                            Сообщество
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Elements Test -->
    <section class="py-8 sm:py-12 bg-parchment-50 dark:bg-ink-800/50">
        <div class="container mx-auto px-4 xs:px-6 sm:px-8">
            <h2 class="text-xl xs:text-2xl sm:text-3xl font-bold text-ink-900 dark:text-parchment-100 mb-6 sm:mb-8">
                Формы и элементы ввода
            </h2>
            
            <div class="max-w-2xl mx-auto">
                <form class="space-y-4 sm:space-y-6">
                    <!-- Mobile-Optimized Form -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-1">
                                Имя
                            </label>
                            <input type="text" 
                                   class="w-full px-3 py-2 text-sm sm:text-base border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500"
                                   placeholder="Ваше имя">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-1">
                                Email
                            </label>
                            <input type="email" 
                                   class="w-full px-3 py-2 text-sm sm:text-base border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500"
                                   placeholder="email@example.com">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-1">
                            Сообщение
                        </label>
                        <textarea rows="4" 
                                  class="w-full px-3 py-2 text-sm sm:text-base border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500 resize-none"
                                  placeholder="Ваше сообщение..."></textarea>
                    </div>
                    
                    <!-- Mobile-Friendly Checkbox -->
                    <label class="flex items-start space-x-3 cursor-pointer">
                        <input type="checkbox" class="mt-1 w-4 h-4 text-quill-600 border-parchment-300 rounded focus:ring-quill-500">
                        <span class="text-sm text-ink-600 dark:text-parchment-300">
                            Я согласен с условиями использования и политикой конфиденциальности
                        </span>
                    </label>
                    
                    <div class="flex flex-col xs:flex-row gap-3">
                        <button type="submit" class="flex-1 btn-primary py-2 sm:py-3">
                            Отправить
                        </button>
                        <button type="button" class="flex-1 btn-secondary py-2 sm:py-3">
                            Отмена
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Table Responsive Test -->
    <section class="py-8 sm:py-12 bg-white dark:bg-ink-900">
        <div class="container mx-auto px-4 xs:px-6 sm:px-8">
            <h2 class="text-xl xs:text-2xl sm:text-3xl font-bold text-ink-900 dark:text-parchment-100 mb-6 sm:mb-8">
                Адаптивные таблицы
            </h2>
            
            <!-- Mobile-First Table -->
            <div class="overflow-x-auto -mx-4 sm:mx-0">
                <div class="inline-block min-w-full align-middle">
                    <div class="overflow-hidden shadow-sm sm:rounded-lg">
                        <table class="min-w-full divide-y divide-parchment-200 dark:divide-ink-700">
                            <thead class="bg-parchment-50 dark:bg-ink-800">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-ink-500 dark:text-parchment-400 uppercase tracking-wider">
                                        Произведение
                                    </th>
                                    <th class="hidden xs:table-cell px-4 py-3 text-left text-xs font-medium text-ink-500 dark:text-parchment-400 uppercase tracking-wider">
                                        Автор
                                    </th>
                                    <th class="hidden sm:table-cell px-4 py-3 text-left text-xs font-medium text-ink-500 dark:text-parchment-400 uppercase tracking-wider">
                                        Жанр
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-ink-500 dark:text-parchment-400 uppercase tracking-wider">
                                        Рейтинг
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-ink-900 divide-y divide-parchment-200 dark:divide-ink-700">
                                @foreach(['Зимний вечер', 'Осенние листья', 'Весеннее утро'] as $title)
                                    <tr class="hover:bg-parchment-50 dark:hover:bg-ink-800 transition-colors">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div>
                                                <div class="text-sm font-medium text-ink-900 dark:text-parchment-100">
                                                    {{ $title }}
                                                </div>
                                                <div class="text-xs text-ink-500 dark:text-parchment-400 xs:hidden">
                                                    Анна Литвинова
                                                </div>
                                            </div>
                                        </td>
                                        <td class="hidden xs:table-cell px-4 py-3 whitespace-nowrap text-sm text-ink-600 dark:text-parchment-300">
                                            Анна Литвинова
                                        </td>
                                        <td class="hidden sm:table-cell px-4 py-3 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs rounded-full bg-quill-100 dark:bg-quill-900/20 text-quill-800 dark:text-quill-300">
                                                Поэзия
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right">
                                            <div class="flex items-center justify-end space-x-1">
                                                <svg class="w-4 h-4 text-manuscript-500" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                                </svg>
                                                <span class="text-sm font-medium text-ink-900 dark:text-parchment-100">4.8</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Touch-Friendly Elements -->
    <section class="py-8 sm:py-12 bg-parchment-50 dark:bg-ink-800/50">
        <div class="container mx-auto px-4 xs:px-6 sm:px-8">
            <h2 class="text-xl xs:text-2xl sm:text-3xl font-bold text-ink-900 dark:text-parchment-100 mb-6 sm:mb-8">
                Touch-оптимизированные элементы
            </h2>
            
            <div class="space-y-6">
                <!-- Large Touch Targets -->
                <div>
                    <h3 class="text-lg font-semibold text-ink-800 dark:text-parchment-200 mb-3">
                        Минимальный размер касания: 44x44px
                    </h3>
                    <div class="flex flex-wrap gap-3">
                        <button class="min-w-[44px] min-h-[44px] p-3 bg-quill-600 text-white rounded-lg hover:bg-quill-700 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                        <button class="min-w-[44px] min-h-[44px] p-3 bg-manuscript-600 text-white rounded-lg hover:bg-manuscript-700 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 7h18M3 12h18M3 17h18"/>
                            </svg>
                        </button>
                        <button class="min-w-[44px] min-h-[44px] p-3 bg-contest-600 text-white rounded-lg hover:bg-contest-700 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Swipeable Cards -->
                <div>
                    <h3 class="text-lg font-semibold text-ink-800 dark:text-parchment-200 mb-3">
                        Горизонтальная прокрутка (свайп на мобильных)
                    </h3>
                    <div class="overflow-x-auto -mx-4 px-4">
                        <div class="flex space-x-4 pb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <div class="flex-shrink-0 w-64 xs:w-72 bg-white dark:bg-ink-800 rounded-lg p-4 shadow-sm">
                                    <div class="aspect-video bg-gradient-to-br from-quill-400 to-quill-600 rounded mb-3"></div>
                                    <h4 class="font-semibold text-ink-900 dark:text-parchment-100 mb-1">
                                        Карточка {{ $i }}
                                    </h4>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300">
                                        Горизонтальная прокрутка для мобильных устройств
                                    </p>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    // Display viewport size
    function updateViewportSize() {
        const width = window.innerWidth;
        const height = window.innerHeight;
        document.getElementById('viewport-size').textContent = `${width}×${height}px`;
    }
    
    updateViewportSize();
    window.addEventListener('resize', updateViewportSize);
</script>
</x-layouts.app>