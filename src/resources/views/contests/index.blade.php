<x-layouts.app 
    :title="'Конкурсы'"
    :meta-description="'Участвуйте в литературных конкурсах Мастерская писателей. Публикуйте свои произведения, получайте обратную связь и выигрывайте призы.'"
    :meta-keywords="'литературные конкурсы, писательские конкурсы, поэзия, проза, рассказы, призы'">
    
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-contest-50 via-quill-50 to-manuscript-50 dark:from-contest-900/20 dark:via-quill-900/20 dark:to-manuscript-900/20 py-12 md:py-16">
        <div class="max-w-container-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-contest-100 dark:bg-contest-900/30 text-contest-700 dark:text-contest-300 text-sm font-medium mb-6">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    Актуальные конкурсы
                </div>
                
                <h1 class="heading-hero mb-6">Литературные конкурсы</h1>
                <p class="text-lg md:text-xl text-ink-600 dark:text-parchment-300 max-w-3xl mx-auto">
                    Участвуйте в конкурсах разных жанров, получайте признание от сообщества и выигрывайте ценные призы за свое творчество
                </p>
            </div>
        </div>
    </section>

    <!-- Filters & Search -->
    <section class="py-8 bg-white dark:bg-ink-900/50 border-b border-parchment-200 dark:border-ink-800">
        <div class="max-w-container-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <!-- Search -->
                <div class="flex-1 max-w-lg">
                    <label for="contest-search" class="sr-only">Поиск конкурсов</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-ink-400 dark:text-parchment-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               id="contest-search" 
                               class="block w-full pl-10 pr-3 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 placeholder-ink-500 dark:placeholder-parchment-400 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200" 
                               placeholder="Поиск по названию или теме конкурса...">
                    </div>
                </div>
                
                <!-- Filters -->
                <div class="flex flex-wrap items-center gap-4">
                    <!-- Status Filter -->
                    <select class="px-4 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200">
                        <option value="">Все статусы</option>
                        <option value="active">Активные</option>
                        <option value="upcoming">Предстоящие</option>
                        <option value="ended">Завершенные</option>
                    </select>
                    
                    <!-- Genre Filter -->
                    <select class="px-4 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200">
                        <option value="">Все жанры</option>
                        <option value="prose">Проза</option>
                        <option value="poetry">Поэзия</option>
                        <option value="short-story">Короткие рассказы</option>
                        <option value="fantasy">Фантастика</option>
                        <option value="drama">Драматургия</option>
                    </select>
                    
                    <!-- Sort -->
                    <select class="px-4 py-3 border border-parchment-300 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800 text-ink-900 dark:text-parchment-100 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:border-quill-500 transition-colors duration-200">
                        <option value="deadline">По дедлайну</option>
                        <option value="prize">По размеру приза</option>
                        <option value="participants">По популярности</option>
                        <option value="newest">Самые новые</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Contest Stats -->
    <section class="py-8 bg-parchment-50 dark:bg-ink-950">
        <div class="max-w-container-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-contest-600 dark:text-contest-400">28</div>
                    <div class="text-sm text-ink-600 dark:text-parchment-400">Активных конкурсов</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-manuscript-600 dark:text-manuscript-400">1.2M₽</div>
                    <div class="text-sm text-ink-600 dark:text-parchment-400">Общий призовой фонд</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-quill-600 dark:text-quill-400">2,847</div>
                    <div class="text-sm text-ink-600 dark:text-parchment-400">Участников в этом месяце</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl md:text-3xl font-bold text-success-600 dark:text-success-400">156</div>
                    <div class="text-sm text-ink-600 dark:text-parchment-400">Победителей за год</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contest Grid -->
    <section class="py-16 md:py-20 bg-white dark:bg-ink-900/50">
        <div class="max-w-container-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                
                <!-- Featured Contest -->
                <article class="lg:col-span-2 card bg-gradient-to-br from-contest-50 to-quill-50 dark:from-contest-900/20 dark:to-quill-900/20 border-2 border-contest-200 dark:border-contest-800 hover:scale-105 transition-all duration-300 group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-contest-500 text-white text-sm font-medium mb-3">
                                <svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                Премиальный конкурс
                            </div>
                            <h3 class="text-2xl font-bold text-ink-900 dark:text-parchment-100 group-hover:text-contest-600 dark:group-hover:text-contest-400 transition-colors duration-200 mb-2">
                                Поэтический слэм 2025
                            </h3>
                            <p class="text-ink-600 dark:text-parchment-300 mb-4">
                                Крупнейший конкурс современной поэзии с онлайн-чтениями. Принимаются стихотворения любых жанров. Финалисты выступят на live-стриме перед жюри именитых поэтов.
                            </p>
                        </div>
                        <div class="text-right text-sm text-ink-500 dark:text-parchment-400 ml-4">
                            <div>До 10 фев</div>
                            <div class="font-semibold text-contest-600 dark:text-contest-400 text-lg">38 дней</div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-4 mb-6 p-4 bg-white/50 dark:bg-ink-800/50 rounded-lg">
                        <div class="text-center">
                            <div class="text-lg font-bold text-contest-600 dark:text-contest-400">100,000₽</div>
                            <div class="text-xs text-ink-500 dark:text-parchment-400">Призовой фонд</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-manuscript-600 dark:text-manuscript-400">203</div>
                            <div class="text-xs text-ink-500 dark:text-parchment-400">Участника</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-quill-600 dark:text-quill-400">Live</div>
                            <div class="text-xs text-ink-500 dark:text-parchment-400">Формат</div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4 text-sm text-ink-500 dark:text-parchment-400">
                            <span class="inline-flex items-center px-2 py-1 rounded bg-contest-100 dark:bg-contest-900/30 text-contest-700 dark:text-contest-300 text-xs font-medium">
                                Поэзия
                            </span>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                До 1000 слов
                            </div>
                        </div>
                        <a href="{{ route('contests.show', 'poetry-slam') }}" class="btn-primary">
                            Участвовать
                        </a>
                    </div>
                </article>

                <!-- Regular Contest Cards -->
                <article class="card hover:scale-105 transition-all duration-300 group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-manuscript-100 dark:bg-manuscript-900/30 text-manuscript-700 dark:text-manuscript-300 text-sm font-medium mb-3">
                                <div class="w-2 h-2 bg-manuscript-500 rounded-full mr-2 animate-pulse"></div>
                                Активный
                            </div>
                            <h3 class="heading-card group-hover:text-quill-600 dark:group-hover:text-quill-400 transition-colors duration-200">
                                Зимняя сказка
                            </h3>
                        </div>
                        <div class="text-right text-sm text-ink-500 dark:text-parchment-400">
                            <div>До 15 янв</div>
                            <div class="font-semibold text-manuscript-600 dark:text-manuscript-400">12 дней</div>
                        </div>
                    </div>
                    
                    <p class="text-ink-600 dark:text-parchment-300 text-sm mb-4 line-clamp-3">
                        Напишите короткий рассказ или сказку на зимнюю тематику. Максимальный объем — 5000 знаков.
                    </p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-parchment-200 dark:border-ink-700">
                        <div class="flex items-center space-x-4 text-sm text-ink-500 dark:text-parchment-400">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                142
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                50,000₽
                            </div>
                        </div>
                        <a href="{{ route('contests.show', 'winter-tale') }}" class="text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 font-semibold text-sm transition-colors duration-200">
                            Подробнее →
                        </a>
                    </div>
                </article>

                <article class="card hover:scale-105 transition-all duration-300 group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-quill-100 dark:bg-quill-900/30 text-quill-700 dark:text-quill-300 text-sm font-medium mb-3">
                                <div class="w-2 h-2 bg-quill-500 rounded-full mr-2"></div>
                                Новый
                            </div>
                            <h3 class="heading-card group-hover:text-quill-600 dark:group-hover:text-quill-400 transition-colors duration-200">
                                Микропроза
                            </h3>
                        </div>
                        <div class="text-right text-sm text-ink-500 dark:text-parchment-400">
                            <div>До 28 янв</div>
                            <div class="font-semibold text-quill-600 dark:text-quill-400">25 дней</div>
                        </div>
                    </div>
                    
                    <p class="text-ink-600 dark:text-parchment-300 text-sm mb-4 line-clamp-3">
                        Конкурс на лучшую микропрозу — рассказы объемом не более 300 слов. Оценивается сила воздействия и мастерство.
                    </p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-parchment-200 dark:border-ink-700">
                        <div class="flex items-center space-x-4 text-sm text-ink-500 dark:text-parchment-400">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                89
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                30,000₽
                            </div>
                        </div>
                        <a href="{{ route('contests.show', 'microprose') }}" class="text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 font-semibold text-sm transition-colors duration-200">
                            Подробнее →
                        </a>
                    </div>
                </article>

                <article class="card hover:scale-105 transition-all duration-300 group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-success-100 dark:bg-success-900/30 text-success-700 dark:text-success-300 text-sm font-medium mb-3">
                                <div class="w-2 h-2 bg-success-500 rounded-full mr-2"></div>
                                Скоро
                            </div>
                            <h3 class="heading-card group-hover:text-quill-600 dark:group-hover:text-quill-400 transition-colors duration-200">
                                Фантастический мир
                            </h3>
                        </div>
                        <div class="text-right text-sm text-ink-500 dark:text-parchment-400">
                            <div>Начало 20 янв</div>
                            <div class="font-semibold text-success-600 dark:text-success-400">17 дней</div>
                        </div>
                    </div>
                    
                    <p class="text-ink-600 dark:text-parchment-300 text-sm mb-4 line-clamp-3">
                        Создайте увлекательную историю в жанре фантастики или фэнтези. Приветствуются оригинальные миры и персонажи.
                    </p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-parchment-200 dark:border-ink-700">
                        <div class="flex items-center space-x-4 text-sm text-ink-500 dark:text-parchment-400">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                12
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                75,000₽
                            </div>
                        </div>
                        <a href="{{ route('contests.show', 'fantasy-world') }}" class="text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 font-semibold text-sm transition-colors duration-200">
                            Подробнее →
                        </a>
                    </div>
                </article>

                <article class="card hover:scale-105 transition-all duration-300 group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-error-100 dark:bg-error-900/30 text-error-700 dark:text-error-300 text-sm font-medium mb-3">
                                <svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                </svg>
                                Завершен
                            </div>
                            <h3 class="heading-card group-hover:text-quill-600 dark:group-hover:text-quill-400 transition-colors duration-200">
                                Осенние мотивы
                            </h3>
                        </div>
                        <div class="text-right text-sm text-ink-500 dark:text-parchment-400">
                            <div>Завершен</div>
                            <div class="font-semibold text-error-600 dark:text-error-400">3 дня назад</div>
                        </div>
                    </div>
                    
                    <p class="text-ink-600 dark:text-parchment-300 text-sm mb-4 line-clamp-3">
                        Конкурс завершен. Спасибо всем участникам! Результаты будут объявлены в течение недели.
                    </p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-parchment-200 dark:border-ink-700">
                        <div class="flex items-center space-x-4 text-sm text-ink-500 dark:text-parchment-400">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                187
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                40,000₽
                            </div>
                        </div>
                        <a href="{{ route('contests.show', 'autumn-motives') }}" class="text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 font-semibold text-sm transition-colors duration-200">
                            Результаты →
                        </a>
                    </div>
                </article>

                <article class="card hover:scale-105 transition-all duration-300 group">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="inline-flex items-center px-3 py-1 rounded-full bg-manuscript-100 dark:bg-manuscript-900/30 text-manuscript-700 dark:text-manuscript-300 text-sm font-medium mb-3">
                                <div class="w-2 h-2 bg-manuscript-500 rounded-full mr-2 animate-pulse"></div>
                                Активный
                            </div>
                            <h3 class="heading-card group-hover:text-quill-600 dark:group-hover:text-quill-400 transition-colors duration-200">
                                Драматургия сегодня
                            </h3>
                        </div>
                        <div class="text-right text-sm text-ink-500 dark:text-parchment-400">
                            <div>До 5 фев</div>
                            <div class="font-semibold text-manuscript-600 dark:text-manuscript-400">33 дня</div>
                        </div>
                    </div>
                    
                    <p class="text-ink-600 dark:text-parchment-300 text-sm mb-4 line-clamp-3">
                        Конкурс современных пьес и сценариев. Покажите свой взгляд на современные проблемы через призму драматургии.
                    </p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-parchment-200 dark:border-ink-700">
                        <div class="flex items-center space-x-4 text-sm text-ink-500 dark:text-parchment-400">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                34
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                25,000₽
                            </div>
                        </div>
                        <a href="{{ route('contests.show', 'modern-drama') }}" class="text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 font-semibold text-sm transition-colors duration-200">
                            Подробнее →
                        </a>
                    </div>
                </article>
            </div>
            
            <!-- Pagination -->
            <div class="flex items-center justify-between">
                <div class="text-sm text-ink-600 dark:text-parchment-400">
                    Показано 1-12 из 28 конкурсов
                </div>
                <nav class="flex items-center space-x-1">
                    <button class="px-3 py-2 text-sm text-ink-600 dark:text-parchment-400 hover:text-quill-600 dark:hover:text-quill-400 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Предыдущая
                    </button>
                    <button class="px-3 py-2 text-sm bg-quill-600 text-white rounded-lg">1</button>
                    <button class="px-3 py-2 text-sm text-ink-600 dark:text-parchment-400 hover:text-quill-600 dark:hover:text-quill-400 rounded-lg hover:bg-quill-50 dark:hover:bg-quill-900/20">2</button>
                    <button class="px-3 py-2 text-sm text-ink-600 dark:text-parchment-400 hover:text-quill-600 dark:hover:text-quill-400 rounded-lg hover:bg-quill-50 dark:hover:bg-quill-900/20">3</button>
                    <button class="px-3 py-2 text-sm text-ink-600 dark:text-parchment-400 hover:text-quill-600 dark:hover:text-quill-400">
                        Следующая
                    </button>
                </nav>
            </div>
        </div>
    </section>

</x-layouts.app>