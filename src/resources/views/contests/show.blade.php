<x-layouts.app 
    :title="'Поэтический слэм 2025'"
    :meta-description="'Участвуйте в премиальном конкурсе современной поэзии с онлайн-чтениями. Призовой фонд 100,000₽. Заявки принимаются до 10 февраля.'"
    :meta-keywords="'поэтический слэм, конкурс поэзии, стихи, литературный конкурс, online чтения'">

    <!-- Contest Hero -->
    <section class="relative bg-gradient-to-br from-contest-600 via-contest-700 to-quill-700 text-white py-16 md:py-20 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="absolute top-0 right-0 w-96 h-96 transform translate-x-32 -translate-y-32" fill="currentColor" viewBox="0 0 100 100">
                <circle cx="20" cy="20" r="2"/>
                <circle cx="80" cy="30" r="1.5"/>
                <circle cx="30" cy="70" r="1"/>
                <circle cx="70" cy="80" r="2.5"/>
                <circle cx="50" cy="15" r="0.5"/>
            </svg>
        </div>
        
        <div class="relative max-w-container-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl">
                <!-- Status Badge -->
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 text-white text-sm font-medium mb-6">
                    <div class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></div>
                    Активный • Премиальный конкурс
                </div>
                
                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Поэтический слэм 2025
                </h1>
                
                <!-- Description -->
                <p class="text-lg md:text-xl text-white/90 mb-8 max-w-3xl">
                    Крупнейший конкурс современной поэзии с онлайн-чтениями. Принимаются стихотворения любых жанров. Финалисты выступят на live-стриме перед жюри именитых поэтов.
                </p>
                
                <!-- Key Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-8">
                    <div class="text-center">
                        <div class="text-2xl md:text-3xl font-bold">100,000₽</div>
                        <div class="text-sm text-white/80">Призовой фонд</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl md:text-3xl font-bold">203</div>
                        <div class="text-sm text-white/80">Участников</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl md:text-3xl font-bold">38</div>
                        <div class="text-sm text-white/80">Дней осталось</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl md:text-3xl font-bold">Live</div>
                        <div class="text-sm text-white/80">Формат финала</div>
                    </div>
                </div>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    @auth
                        <button x-data @click="$dispatch('open-submission-modal')" class="btn-primary bg-white text-contest-700 hover:bg-parchment-50 px-8 py-4 text-lg font-semibold">
                            Подать заявку
                        </button>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary bg-white text-contest-700 hover:bg-parchment-50 px-8 py-4 text-lg font-semibold inline-flex items-center justify-center">
                            Зарегистрироваться для участия
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    @endauth
                    <button class="btn-secondary bg-transparent border-2 border-white text-white hover:bg-white hover:text-contest-700 px-8 py-4 text-lg font-semibold">
                        Добавить в избранное
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-16 md:py-20">
        <div class="max-w-container-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Timeline -->
                    <div class="card">
                        <h2 class="heading-section mb-6">Временная линия</h2>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-10 h-10 bg-success-100 dark:bg-success-900/30 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-success-600 dark:text-success-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <h3 class="font-semibold text-ink-900 dark:text-parchment-100">Начало приема заявок</h3>
                                        <span class="text-sm text-success-600 dark:text-success-400 font-medium">Завершено</span>
                                    </div>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300">3 января 2025 • Конкурс официально открыт для подачи заявок</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-10 h-10 bg-contest-100 dark:bg-contest-900/30 rounded-full flex items-center justify-center">
                                    <div class="w-3 h-3 bg-contest-600 dark:bg-contest-400 rounded-full animate-pulse"></div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <h3 class="font-semibold text-ink-900 dark:text-parchment-100">Прием заявок</h3>
                                        <span class="text-sm text-contest-600 dark:text-contest-400 font-medium">Активно • 38 дней</span>
                                    </div>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300">До 10 февраля 2025 • Подавайте свои произведения до истечения срока</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-10 h-10 bg-parchment-200 dark:bg-ink-700 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-ink-400 dark:text-parchment-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <h3 class="font-semibold text-ink-900 dark:text-parchment-100">Отбор финалистов</h3>
                                        <span class="text-sm text-ink-500 dark:text-parchment-400">Ожидается</span>
                                    </div>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300">11-20 февраля 2025 • Жюри выберет лучшие работы для финального этапа</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-10 h-10 bg-parchment-200 dark:bg-ink-700 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-ink-400 dark:text-parchment-500" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <h3 class="font-semibold text-ink-900 dark:text-parchment-100">Финальные чтения</h3>
                                        <span class="text-sm text-ink-500 dark:text-parchment-400">Ожидается</span>
                                    </div>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300">25 февраля 2025 • Live-стрим с чтениями финалистов и объявлением победителей</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rules & Requirements -->
                    <div class="card">
                        <h2 class="heading-section mb-6">Правила и требования</h2>
                        <div class="prose prose-lg max-w-none">
                            
                            <!-- Basic Requirements -->
                            <div class="mb-6">
                                <h3 class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-3">Основные требования</h3>
                                <ul class="space-y-2 text-ink-600 dark:text-parchment-300">
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-success-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                        Принимаются стихотворения любых жанров и направлений
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-success-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                        Максимальный объем — 1000 слов
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-success-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                        Произведения должны быть оригинальными и неопубликованными ранее
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-success-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                        Один участник может подать до 3 произведений
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 text-success-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                        Участие бесплатное для зарегистрированных пользователей
                                    </li>
                                </ul>
                            </div>

                            <!-- Evaluation Criteria -->
                            <div class="mb-6">
                                <h3 class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-3">Критерии оценки</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="p-4 bg-quill-50 dark:bg-quill-900/20 rounded-lg">
                                        <h4 class="font-semibold text-quill-800 dark:text-quill-300 mb-2">Художественная ценность</h4>
                                        <p class="text-sm text-quill-700 dark:text-quill-400">Оригинальность, глубина образов, эмоциональное воздействие</p>
                                    </div>
                                    <div class="p-4 bg-manuscript-50 dark:bg-manuscript-900/20 rounded-lg">
                                        <h4 class="font-semibold text-manuscript-800 dark:text-manuscript-300 mb-2">Техническое мастерство</h4>
                                        <p class="text-sm text-manuscript-700 dark:text-manuscript-400">Стихосложение, ритм, рифма, языковое мастерство</p>
                                    </div>
                                    <div class="p-4 bg-contest-50 dark:bg-contest-900/20 rounded-lg">
                                        <h4 class="font-semibold text-contest-800 dark:text-contest-300 mb-2">Актуальность темы</h4>
                                        <p class="text-sm text-contest-700 dark:text-contest-400">Современность, релевантность, социальная значимость</p>
                                    </div>
                                    <div class="p-4 bg-success-50 dark:bg-success-900/20 rounded-lg">
                                        <h4 class="font-semibold text-success-800 dark:text-success-300 mb-2">Исполнительский потенциал</h4>
                                        <p class="text-sm text-success-700 dark:text-success-400">Подходит ли для устного исполнения в формате слэма</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Format Info -->
                            <div>
                                <h3 class="text-xl font-semibold text-ink-900 dark:text-parchment-100 mb-3">Особенности конкурса</h3>
                                <div class="space-y-3 text-ink-600 dark:text-parchment-300">
                                    <p>
                                        <strong>Предварительный отбор:</strong> Жюри выберет 15 лучших произведений для участия в финальном этапе.
                                    </p>
                                    <p>
                                        <strong>Финальные чтения:</strong> Финалисты выступят в live-стриме, читая свои произведения перед жюри и зрителями. Каждому участнику дается 5 минут.
                                    </p>
                                    <p>
                                        <strong>Жюри:</strong> Известные поэты, литературные критики и представители издательств.
                                    </p>
                                    <p>
                                        <strong>Зрительское голосование:</strong> Помимо оценок жюри, учитывается мнение зрителей онлайн-трансляции.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Prizes -->
                    <div class="card bg-gradient-to-br from-manuscript-50 to-contest-50 dark:from-manuscript-900/20 dark:to-contest-900/20 border border-manuscript-200 dark:border-manuscript-800">
                        <h2 class="heading-section mb-6">Призы и награды</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- First Place -->
                            <div class="text-center p-6 bg-white dark:bg-ink-800 rounded-lg border-2 border-manuscript-300 dark:border-manuscript-700">
                                <div class="w-16 h-16 bg-manuscript-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-manuscript-700 dark:text-manuscript-300 mb-2">1-е место</h3>
                                <div class="text-3xl font-bold text-manuscript-600 dark:text-manuscript-400 mb-2">50,000₽</div>
                                <ul class="text-sm text-ink-600 dark:text-parchment-300 space-y-1">
                                    <li>• Публикация в альманахе</li>
                                    <li>• Сертификат победителя</li>
                                    <li>• Мастер-класс с известным поэтом</li>
                                </ul>
                            </div>
                            
                            <!-- Second Place -->
                            <div class="text-center p-6 bg-white dark:bg-ink-800 rounded-lg border border-parchment-300 dark:border-parchment-700">
                                <div class="w-16 h-16 bg-quill-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-quill-700 dark:text-quill-300 mb-2">2-е место</h3>
                                <div class="text-3xl font-bold text-quill-600 dark:text-quill-400 mb-2">30,000₽</div>
                                <ul class="text-sm text-ink-600 dark:text-parchment-300 space-y-1">
                                    <li>• Публикация в альманахе</li>
                                    <li>• Сертификат призера</li>
                                    <li>• Консультация редактора</li>
                                </ul>
                            </div>
                            
                            <!-- Third Place -->
                            <div class="text-center p-6 bg-white dark:bg-ink-800 rounded-lg border border-parchment-300 dark:border-parchment-700">
                                <div class="w-16 h-16 bg-contest-500 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-contest-700 dark:text-contest-300 mb-2">3-е место</h3>
                                <div class="text-3xl font-bold text-contest-600 dark:text-contest-400 mb-2">20,000₽</div>
                                <ul class="text-sm text-ink-600 dark:text-parchment-300 space-y-1">
                                    <li>• Публикация в альманахе</li>
                                    <li>• Сертификат призера</li>
                                    <li>• Отзыв от жюри</li>
                                </ul>
                            </div>
                        </div>
                        
                        <!-- Additional Prizes -->
                        <div class="mt-6 p-4 bg-white/50 dark:bg-ink-800/50 rounded-lg">
                            <h4 class="font-semibold text-ink-900 dark:text-parchment-100 mb-2">Дополнительные призы</h4>
                            <ul class="text-sm text-ink-600 dark:text-parchment-300 space-y-1">
                                <li>• <strong>Приз зрительских симпатий:</strong> Дополнительные 10,000₽ от голосования онлайн-аудитории</li>
                                <li>• <strong>Лучший дебют:</strong> 5,000₽ для участника младше 25 лет</li>
                                <li>• <strong>Лучшая социальная тема:</strong> Публикация в тематическом сборнике</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Recent Submissions (if public) -->
                    <div class="card">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="heading-section">Последние работы участников</h2>
                            <span class="text-sm text-ink-500 dark:text-parchment-400">203 заявки</span>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4 p-4 bg-parchment-50 dark:bg-ink-800/50 rounded-lg">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=40&h=40&fit=crop&crop=face" 
                                     alt="Анна Морская" class="w-10 h-10 rounded-full">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <h4 class="font-semibold text-ink-900 dark:text-parchment-100">«Зимний вечер в городе»</h4>
                                        <span class="text-sm text-ink-500 dark:text-parchment-400">2 часа назад</span>
                                    </div>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300 mb-2">Анна Морская</p>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300 italic line-clamp-2">
                                        "Снег кружится за окном, укрывая город сном. В тишине зимнего вечера слышны только..."
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4 p-4 bg-parchment-50 dark:bg-ink-800/50 rounded-lg">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face" 
                                     alt="Михаил Северов" class="w-10 h-10 rounded-full">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <h4 class="font-semibold text-ink-900 dark:text-parchment-100">«Цифровые мечты»</h4>
                                        <span class="text-sm text-ink-500 dark:text-parchment-400">5 часов назад</span>
                                    </div>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300 mb-2">Михаил Северов</p>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300 italic line-clamp-2">
                                        "В экранах синих утопаем мы, забыв про звезды и луну..."
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4 p-4 bg-parchment-50 dark:bg-ink-800/50 rounded-lg">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=40&h=40&fit=crop&crop=face" 
                                     alt="Елена Лесная" class="w-10 h-10 rounded-full">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <h4 class="font-semibold text-ink-900 dark:text-parchment-100">«Материнское сердце»</h4>
                                        <span class="text-sm text-ink-500 dark:text-parchment-400">1 день назад</span>
                                    </div>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300 mb-2">Елена Лесная</p>
                                    <p class="text-sm text-ink-600 dark:text-parchment-300 italic line-clamp-2">
                                        "Бьется сердце материнское, беспокойно день и ночь..."
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 text-center">
                            <button class="btn-secondary">Показать все заявки</button>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    
                    <!-- Quick Info -->
                    <div class="card sticky top-8">
                        <h3 class="font-semibold text-ink-900 dark:text-parchment-100 mb-4">Быстрые факты</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Статус:</span>
                                <span class="inline-flex items-center px-2 py-1 rounded bg-contest-100 dark:bg-contest-900/30 text-contest-700 dark:text-contest-300 text-xs font-medium">
                                    Активный
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Дедлайн:</span>
                                <span class="text-sm font-medium text-ink-900 dark:text-parchment-100">10 февраля 2025</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Участников:</span>
                                <span class="text-sm font-medium text-ink-900 dark:text-parchment-100">203</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Максимум работ:</span>
                                <span class="text-sm font-medium text-ink-900 dark:text-parchment-100">3 на участника</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Объем:</span>
                                <span class="text-sm font-medium text-ink-900 dark:text-parchment-100">До 1000 слов</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-ink-600 dark:text-parchment-300">Жанр:</span>
                                <span class="text-sm font-medium text-ink-900 dark:text-parchment-100">Поэзия</span>
                            </div>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-parchment-200 dark:border-ink-700">
                            @auth
                                <button x-data @click="$dispatch('open-submission-modal')" class="w-full btn-primary mb-3">Подать заявку</button>
                                <button class="w-full btn-secondary text-sm">Добавить в избранное</button>
                            @else
                                <a href="{{ route('register') }}" class="w-full btn-primary mb-3 block text-center">Зарегистрироваться</a>
                                <p class="text-xs text-ink-500 dark:text-parchment-400 text-center">
                                    Нужна регистрация для участия
                                </p>
                            @endauth
                        </div>
                    </div>

                    <!-- Organizer -->
                    <div class="card">
                        <h3 class="font-semibold text-ink-900 dark:text-parchment-100 mb-4">Организатор</h3>
                        <div class="flex items-start space-x-3">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=40&h=40&fit=crop&crop=face" 
                                 alt="Литературная студия Слово" class="w-10 h-10 rounded-full">
                            <div>
                                <h4 class="font-medium text-ink-900 dark:text-parchment-100">Литературная студия «Слово»</h4>
                                <p class="text-sm text-ink-600 dark:text-parchment-300 mb-2">Организатор с 2019 года</p>
                                <div class="flex items-center space-x-4 text-xs text-ink-500 dark:text-parchment-400">
                                    <span>47 конкурсов</span>
                                    <span>•</span>
                                    <span>4.9/5 рейтинг</span>
                                </div>
                            </div>
                        </div>
                        <button class="w-full mt-4 text-sm text-quill-600 dark:text-quill-400 hover:text-quill-700 dark:hover:text-quill-300 font-medium">
                            Посмотреть профиль →
                        </button>
                    </div>

                    <!-- Jury -->
                    <div class="card">
                        <h3 class="font-semibold text-ink-900 dark:text-parchment-100 mb-4">Жюри</h3>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=32&h=32&fit=crop&crop=face" 
                                     alt="Анатолий Иванов" class="w-8 h-8 rounded-full">
                                <div>
                                    <div class="text-sm font-medium text-ink-900 dark:text-parchment-100">Анатолий Иванов</div>
                                    <div class="text-xs text-ink-500 dark:text-parchment-400">Поэт, лауреат премии «Поэт года»</div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=32&h=32&fit=crop&crop=face" 
                                     alt="Мария Светлова" class="w-8 h-8 rounded-full">
                                <div>
                                    <div class="text-sm font-medium text-ink-900 dark:text-parchment-100">Мария Светлова</div>
                                    <div class="text-xs text-ink-500 dark:text-parchment-400">Литературный критик, издатель</div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=32&h=32&fit=crop&crop=face" 
                                     alt="Владимир Романов" class="w-8 h-8 rounded-full">
                                <div>
                                    <div class="text-sm font-medium text-ink-900 dark:text-parchment-100">Владимир Романов</div>
                                    <div class="text-xs text-ink-500 dark:text-parchment-400">Главный редактор журнала «Современная поэзия»</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Related Contests -->
                    <div class="card">
                        <h3 class="font-semibold text-ink-900 dark:text-parchment-100 mb-4">Похожие конкурсы</h3>
                        <div class="space-y-4">
                            <div class="border-l-4 border-manuscript-400 pl-3">
                                <h4 class="font-medium text-ink-900 dark:text-parchment-100 text-sm">Микропроза</h4>
                                <p class="text-xs text-ink-600 dark:text-parchment-300">До 28 января • 30,000₽</p>
                            </div>
                            <div class="border-l-4 border-contest-400 pl-3">
                                <h4 class="font-medium text-ink-900 dark:text-parchment-100 text-sm">Зимняя сказка</h4>
                                <p class="text-xs text-ink-600 dark:text-parchment-300">До 15 января • 50,000₽</p>
                            </div>
                            <div class="border-l-4 border-success-400 pl-3">
                                <h4 class="font-medium text-ink-900 dark:text-parchment-100 text-sm">Фантастический мир</h4>
                                <p class="text-xs text-ink-600 dark:text-parchment-300">Скоро • 75,000₽</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Submission Modal -->
    <div x-data="{ open: false }" 
         @open-submission-modal.window="open = true"
         @keydown.escape.window="open = false"
         x-show="open" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-75" @click="open = false"></div>
        
        <!-- Modal -->
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="relative w-full max-w-5xl max-h-[90vh] overflow-hidden bg-white dark:bg-ink-900 rounded-lg shadow-modal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @click.stop>
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between p-6 border-b border-parchment-200 dark:border-ink-700">
                    <h3 class="text-2xl font-bold text-ink-900 dark:text-parchment-100">
                        Подача заявки
                    </h3>
                    <button @click="open = false" 
                            class="p-2 rounded-lg text-ink-600 dark:text-parchment-400 hover:bg-parchment-100 dark:hover:bg-ink-800 transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="p-6 max-h-[calc(90vh-140px)] overflow-y-auto">
                    <livewire:contest-submission 
                        :contest-id="'poetry-slam-2025'" 
                        :contest-title="'Поэтический слэм 2025'"
                        @submission-success="open = false" />
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Close modal on successful submission
            document.addEventListener('livewire:init', () => {
                Livewire.on('submission-success', () => {
                    // Close modal after short delay to show success message
                    setTimeout(() => {
                        document.dispatchEvent(new CustomEvent('close-submission-modal'));
                    }, 2000);
                });
            });
        </script>
    @endpush

</x-layouts.app>