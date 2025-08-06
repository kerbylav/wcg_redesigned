<x-layouts.app>
<div class="container mx-auto px-4 py-8 space-y-12">
    <div class="text-center">
        <h1 class="heading-section mb-4">Демонстрация компонентов UI</h1>
        <p class="text-ink-600 dark:text-parchment-300 max-w-2xl mx-auto">
            Интерактивные компоненты Мастерская писателей, созданные с помощью Alpine.js и TailwindCSS v4
        </p>
    </div>

    <!-- Theme Controls -->
    <section class="space-y-6">
        <h2 class="text-2xl font-bold text-ink-900 dark:text-parchment-100">Управление темой</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Simple Toggle -->
            <div class="space-y-3">
                <h3 class="text-lg font-semibold">Простое переключение</h3>
                <div class="flex justify-center">
                    <x-theme-toggle variant="button" />
                </div>
            </div>
            
            <!-- Dropdown Toggle -->
            <div class="space-y-3">
                <h3 class="text-lg font-semibold">Выпадающее меню</h3>
                <div class="flex justify-center">
                    <x-theme-toggle variant="dropdown" />
                </div>
            </div>
            
            <!-- Inline Toggle -->
            <div class="space-y-3">
                <h3 class="text-lg font-semibold">Инлайн переключатель</h3>
                <div class="flex justify-center">
                    <x-theme-toggle variant="inline" />
                </div>
            </div>
        </div>
        
        <div class="bg-parchment-50 dark:bg-ink-900/50 rounded-lg p-4">
            <h4 class="font-semibold text-ink-900 dark:text-parchment-100 mb-2">Особенности системы тем:</h4>
            <ul class="text-sm text-ink-600 dark:text-parchment-300 space-y-1">
                <li>• <strong>Светлая тема:</strong> Принудительно включает светлый режим</li>
                <li>• <strong>Тёмная тема:</strong> Принудительно включает тёмный режим</li>
                <li>• <strong>Системная тема:</strong> Следует настройкам операционной системы</li>
                <li>• <strong>Автосохранение:</strong> Настройки сохраняются в localStorage</li>
                <li>• <strong>Без мерцания:</strong> Тема применяется до загрузки страницы</li>
            </ul>
        </div>
    </section>

    <!-- Dropdowns -->
    <section class="space-y-6">
        <h2 class="text-2xl font-bold text-ink-900 dark:text-parchment-100">Выпадающие меню</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Basic Dropdown -->
            <div>
                <h3 class="text-lg font-semibold mb-3">Базовое меню</h3>
                <x-dropdown align="left">
                    <x-slot name="trigger">
                        <button class="btn-secondary">
                            Меню пользователя
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown.item href="#" icon='<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>'>
                            Профиль
                        </x-dropdown.item>
                        <x-dropdown.item href="#" icon='<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'>
                            Настройки
                        </x-dropdown.item>
                        <x-dropdown.item href="#" icon='<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>' danger>
                            Выйти
                        </x-dropdown.item>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Right Aligned Dropdown -->
            <div>
                <h3 class="text-lg font-semibold mb-3">Выравнивание справа</h3>
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="btn-primary">
                            Действия
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown.item href="#">Редактировать</x-dropdown.item>
                        <x-dropdown.item href="#">Дублировать</x-dropdown.item>
                        <x-dropdown.item href="#">Архивировать</x-dropdown.item>
                        <x-dropdown.item href="#" danger>Удалить</x-dropdown.item>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </section>

    <!-- Modals -->
    <section class="space-y-6">
        <h2 class="text-2xl font-bold text-ink-900 dark:text-parchment-100">Модальные окна</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button @click="$dispatch('open-modal', 'basic-modal')" class="btn-primary">
                Базовое модальное окно
            </button>
            
            <button @click="$dispatch('open-modal', 'form-modal')" class="btn-secondary">
                Модальное окно с формой
            </button>
            
            <button @click="$dispatch('open-confirm', { 
                action: () => alert('Подтверждено!'),
                title: 'Удалить произведение?',
                message: 'Это действие нельзя будет отменить. Произведение будет удалено навсегда.',
                type: 'danger'
            })" class="btn-danger">
                Подтверждение удаления
            </button>
        </div>

        <!-- Basic Modal -->
        <x-modal name="basic-modal" title="Информация о произведении">
            <div class="space-y-4">
                <p class="text-ink-700 dark:text-parchment-200">
                    Это базовое модальное окно с информацией о произведении. Здесь может быть любой контент.
                </p>
                <div class="bg-parchment-50 dark:bg-ink-900/50 p-4 rounded-lg">
                    <h4 class="font-semibold text-ink-900 dark:text-parchment-100">Детали произведения</h4>
                    <ul class="mt-2 text-sm text-ink-600 dark:text-parchment-300 space-y-1">
                        <li>• Автор: Анна Литвинова</li>
                        <li>• Жанр: Фантастика</li>
                        <li>• Дата публикации: 15 октября 2024</li>
                        <li>• Количество слов: 2,547</li>
                    </ul>
                </div>
            </div>
        </x-modal>

        <!-- Form Modal -->
        <x-modal name="form-modal" title="Создать новый конкурс" max-width="lg">
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-2">
                        Название конкурса
                    </label>
                    <input type="text" 
                           class="w-full px-3 py-2 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-2">
                        Описание
                    </label>
                    <textarea rows="4" 
                              class="w-full px-3 py-2 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500 resize-none"></textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-2">
                            Дата начала
                        </label>
                        <input type="date" 
                               class="w-full px-3 py-2 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-ink-700 dark:text-parchment-200 mb-2">
                            Дата окончания
                        </label>
                        <input type="date" 
                               class="w-full px-3 py-2 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500">
                    </div>
                </div>
            </form>
            
            <x-slot name="footer">
                <button type="button" class="btn-secondary">Отмена</button>
                <button type="button" class="btn-primary">Создать конкурс</button>
            </x-slot>
        </x-modal>
    </section>

    <!-- Tabs -->
    <section class="space-y-6">
        <h2 class="text-2xl font-bold text-ink-900 dark:text-parchment-100">Вкладки</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Default Tabs -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Обычные вкладки</h3>
                <x-tabs default-tab="overview">
                    <x-slot name="navigation">
                        <x-tab.button tab="overview" icon='<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>'>
                            Обзор
                        </x-tab.button>
                        <x-tab.button tab="statistics">
                            Статистика
                        </x-tab.button>
                        <x-tab.button tab="settings">
                            Настройки
                        </x-tab.button>
                    </x-slot>

                    <x-tab.content tab="overview">
                        <div class="prose prose-sm max-w-none text-ink-700 dark:text-parchment-200">
                            <h4>Обзор платформы</h4>
                            <p>Мастерская писателей — это социальная платформа для писателей, где можно публиковать свои произведения, участвовать в конкурсах и общаться с единомышленниками.</p>
                            <ul>
                                <li>Публикация произведений</li>
                                <li>Участие в конкурсах</li>
                                <li>Система рейтингов и отзывов</li>
                                <li>Сообщество авторов</li>
                            </ul>
                        </div>
                    </x-tab.content>

                    <x-tab.content tab="statistics">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-parchment-50 dark:bg-ink-900/50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-quill-600 dark:text-quill-400">1,247</div>
                                <div class="text-sm text-ink-600 dark:text-parchment-300">Активных авторов</div>
                            </div>
                            <div class="bg-parchment-50 dark:bg-ink-900/50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-manuscript-600 dark:text-manuscript-400">3,891</div>
                                <div class="text-sm text-ink-600 dark:text-parchment-300">Произведений</div>
                            </div>
                            <div class="bg-parchment-50 dark:bg-ink-900/50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-contest-600 dark:text-contest-400">24</div>
                                <div class="text-sm text-ink-600 dark:text-parchment-300">Активных конкурсов</div>
                            </div>
                            <div class="bg-parchment-50 dark:bg-ink-900/50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-ink-600 dark:text-parchment-300">12,547</div>
                                <div class="text-sm text-ink-600 dark:text-parchment-300">Комментариев</div>
                            </div>
                        </div>
                    </x-tab.content>

                    <x-tab.content tab="settings">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h5 class="font-medium text-ink-900 dark:text-parchment-100">Уведомления по email</h5>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300">Получать уведомления о новых комментариях</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" checked>
                                    <div class="relative w-11 h-6 bg-parchment-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-quill-300 dark:peer-focus:ring-quill-800 rounded-full peer dark:bg-ink-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-parchment-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-ink-600 peer-checked:bg-quill-600"></div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <h5 class="font-medium text-ink-900 dark:text-parchment-100">Публичный профиль</h5>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300">Показывать профиль другим пользователям</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="relative w-11 h-6 bg-parchment-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-quill-300 dark:peer-focus:ring-quill-800 rounded-full peer dark:bg-ink-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-parchment-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-ink-600 peer-checked:bg-quill-600"></div>
                                </label>
                            </div>
                        </div>
                    </x-tab.content>
                </x-tabs>
            </div>

            <!-- Underline Tabs -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Вкладки с подчеркиванием</h3>
                <x-tabs default-tab="recent" variant="underline">
                    <x-slot name="navigation">
                        <x-tab.button tab="recent" variant="underline">
                            Недавние
                        </x-tab.button>
                        <x-tab.button tab="popular" variant="underline">
                            Популярные
                        </x-tab.button>
                        <x-tab.button tab="favorites" variant="underline">
                            Избранное
                        </x-tab.button>
                    </x-slot>

                    <x-tab.content tab="recent">
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3 p-3 bg-white dark:bg-ink-800 rounded-lg border border-parchment-200 dark:border-ink-700">
                                <div class="w-2 h-2 bg-success-500 rounded-full"></div>
                                <div class="flex-1">
                                    <h6 class="font-medium text-ink-900 dark:text-parchment-100">Зимний вечер</h6>
                                    <p class="text-xs text-ink-500 dark:text-parchment-400">Опубликовано 2 часа назад</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3 p-3 bg-white dark:bg-ink-800 rounded-lg border border-parchment-200 dark:border-ink-700">
                                <div class="w-2 h-2 bg-info-500 rounded-full"></div>
                                <div class="flex-1">
                                    <h6 class="font-medium text-ink-900 dark:text-parchment-100">Письма из прошлого</h6>
                                    <p class="text-xs text-ink-500 dark:text-parchment-400">Опубликовано 1 день назад</p>
                                </div>
                            </div>
                        </div>
                    </x-tab.content>

                    <x-tab.content tab="popular">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-white dark:bg-ink-800 rounded-lg border border-parchment-200 dark:border-ink-700">
                                <div>
                                    <h6 class="font-medium text-ink-900 dark:text-parchment-100">Осенние листья</h6>
                                    <p class="text-xs text-ink-500 dark:text-parchment-400">Автор: Марина Соколова</p>
                                </div>
                                <div class="flex items-center space-x-1 text-manuscript-600 dark:text-manuscript-400">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    <span class="text-sm font-medium">4.8</span>
                                </div>
                            </div>
                        </div>
                    </x-tab.content>

                    <x-tab.content tab="favorites">
                        <div class="text-center py-8 text-ink-500 dark:text-parchment-400">
                            <svg class="mx-auto w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <p>У вас пока нет избранных произведений</p>
                        </div>
                    </x-tab.content>
                </x-tabs>
            </div>
        </div>
    </section>

    <!-- Accordions -->
    <section class="space-y-6">
        <h2 class="text-2xl font-bold text-ink-900 dark:text-parchment-100">Аккордеоны</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Default Accordion -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Базовый аккордеон</h3>
                <x-accordion>
                    <x-accordion.item id="faq1" title="Как опубликовать произведение?" icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' open>
                        <p class="mb-4">
                            Для публикации произведения выполните следующие шаги:
                        </p>
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Войдите в свой аккаунт или зарегистрируйтесь</li>
                            <li>Нажмите кнопку "Добавить произведение" в личном кабинете</li>
                            <li>Заполните форму с названием, жанром и текстом</li>
                            <li>Выберите настройки приватности</li>
                            <li>Нажмите "Опубликовать"</li>
                        </ol>
                    </x-accordion.item>

                    <x-accordion.item id="faq2" title="Как участвовать в конкурсах?">
                        <p class="mb-4">
                            Участие в конкурсах — отличный способ показать свои произведения более широкой аудитории:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-sm">
                            <li>Просмотрите список активных конкурсов на главной странице</li>
                            <li>Ознакомьтесь с правилами и требованиями конкурса</li>
                            <li>Подготовьте произведение в соответствии с темой</li>
                            <li>Отправьте заявку до окончания срока подачи</li>
                        </ul>
                    </x-accordion.item>

                    <x-accordion.item id="faq3" title="Система рейтингов и отзывов">
                        <p class="mb-4">
                            На платформе действует прозрачная система оценок:
                        </p>
                        <ul class="list-disc list-inside space-y-2 text-sm">
                            <li>Пользователи могут оценивать произведения от 1 до 5 звезд</li>
                            <li>Оставлять развернутые комментарии и отзывы</li>
                            <li>Авторы получают уведомления о новых оценках</li>
                            <li>Рейтинг влияет на популярность произведения</li>
                        </ul>
                    </x-accordion.item>
                </x-accordion>
            </div>

            <!-- Bordered Accordion -->
            <div>
                <h3 class="text-lg font-semibold mb-4">Аккордеон с границами</h3>
                <x-accordion variant="bordered" multiple>
                    <x-accordion.item id="tech1" title="Технические требования" variant="bordered">
                        <div class="space-y-3">
                            <div>
                                <h5 class="font-medium text-ink-900 dark:text-parchment-100 mb-2">Поддерживаемые форматы:</h5>
                                <ul class="text-sm space-y-1">
                                    <li>• Текст: .txt, .doc, .docx</li>
                                    <li>• Максимальный размер: 10 МБ</li>
                                    <li>• Максимальная длина: 50,000 слов</li>
                                </ul>
                            </div>
                        </div>
                    </x-accordion.item>

                    <x-accordion.item id="tech2" title="Настройки приватности" variant="bordered">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-parchment-50 dark:bg-ink-900/50 rounded-lg">
                                <div>
                                    <h6 class="font-medium">Публичное</h6>
                                    <p class="text-xs text-ink-600 dark:text-parchment-300">Видно всем пользователям</p>
                                </div>
                                <div class="w-3 h-3 bg-success-500 rounded-full"></div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-parchment-50 dark:bg-ink-900/50 rounded-lg">
                                <div>
                                    <h6 class="font-medium">Только друзья</h6>
                                    <p class="text-xs text-ink-600 dark:text-parchment-300">Видно только вашим друзьям</p>
                                </div>
                                <div class="w-3 h-3 bg-warning-500 rounded-full"></div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-parchment-50 dark:bg-ink-900/50 rounded-lg">
                                <div>
                                    <h6 class="font-medium">Приватное</h6>
                                    <p class="text-xs text-ink-600 dark:text-parchment-300">Видно только вам</p>
                                </div>
                                <div class="w-3 h-3 bg-error-500 rounded-full"></div>
                            </div>
                        </div>
                    </x-accordion.item>

                    <x-accordion.item id="tech3" title="Модерация контента" variant="bordered">
                        <p class="text-sm mb-3">
                            Все произведения проходят автоматическую и ручную модерацию:
                        </p>
                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="p-2 bg-success-50 dark:bg-success-900/20 rounded border border-success-200 dark:border-success-800">
                                <strong class="text-success-700 dark:text-success-300">Разрешено:</strong>
                                <br>Художественная литература, поэзия, эссе
                            </div>
                            <div class="p-2 bg-error-50 dark:bg-error-900/20 rounded border border-error-200 dark:border-error-800">
                                <strong class="text-error-700 dark:text-error-300">Запрещено:</strong>
                                <br>Экстремизм, плагиат, спам
                            </div>
                        </div>
                    </x-accordion.item>
                </x-accordion>
            </div>
        </div>
    </section>

    <!-- Toast Notifications -->
    <section class="space-y-6">
        <h2 class="text-2xl font-bold text-ink-900 dark:text-parchment-100">Уведомления</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button @click="$dispatch('notify', {
                type: 'success',
                title: 'Успешно!',
                message: 'Произведение опубликовано',
                duration: 4000
            })" class="btn-success">
                Успех
            </button>
            
            <button @click="$dispatch('notify', {
                type: 'error', 
                title: 'Ошибка!',
                message: 'Не удалось сохранить изменения',
                duration: 5000
            })" class="btn-danger">
                Ошибка
            </button>
            
            <button @click="$dispatch('notify', {
                type: 'warning',
                title: 'Внимание!',
                message: 'Произведение содержит ошибки',
                duration: 4000
            })" class="btn-warning">
                Предупреждение
            </button>
            
            <button @click="$dispatch('notify', {
                type: 'info',
                title: 'Информация',
                message: 'Новый комментарий к произведению',
                duration: 3000
            })" class="btn-secondary">
                Информация
            </button>
        </div>
    </section>
</div>

<!-- Toast Container -->
<x-toast position="top-right" />

<!-- Confirmation Modal -->
<x-confirm-modal />
</x-layouts.app>