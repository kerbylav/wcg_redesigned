@props([
    'name' => 'confirm',
    'title' => 'Подтвердите действие',
    'message' => 'Вы уверены, что хотите выполнить это действие?',
    'confirmText' => 'Подтвердить',
    'cancelText' => 'Отмена',
    'type' => 'danger', // danger, warning, info
    'action' => null,
])

@php
$typeClasses = match($type) {
    'danger' => [
        'icon' => 'text-error-600',
        'button' => 'bg-error-600 hover:bg-error-700 focus:ring-error-500 text-white',
        'bg' => 'bg-error-100 dark:bg-error-900/20'
    ],
    'warning' => [
        'icon' => 'text-warning-600',
        'button' => 'bg-warning-600 hover:bg-warning-700 focus:ring-warning-500 text-white',
        'bg' => 'bg-warning-100 dark:bg-warning-900/20'
    ],
    'info' => [
        'icon' => 'text-info-600', 
        'button' => 'bg-info-600 hover:bg-info-700 focus:ring-info-500 text-white',
        'bg' => 'bg-info-100 dark:bg-info-900/20'
    ],
    default => [
        'icon' => 'text-error-600',
        'button' => 'bg-error-600 hover:bg-error-700 focus:ring-error-500 text-white',
        'bg' => 'bg-error-100 dark:bg-error-900/20'
    ]
};
@endphp

<div x-data="{ show: false, action: null, resolve: null }"
     x-on:open-confirm.window="
        show = true; 
        action = $event.detail.action || null;
        $event.detail.resolve && (resolve = $event.detail.resolve);
     "
     x-on:keydown.escape.window="show = false"
     x-show="show"
     class="fixed inset-0 overflow-y-auto z-50"
     style="display: none;">
    
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-ink-500/75 dark:bg-ink-900/75 backdrop-blur-sm transition-opacity"
         @click="show = false"></div>

    <!-- Modal Content -->
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div x-show="show"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"  
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative transform overflow-hidden rounded-lg bg-white dark:bg-ink-800 px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6">
            
            <div class="sm:flex sm:items-start">
                <!-- Icon -->
                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full {{ $typeClasses['bg'] }} sm:mx-0 sm:h-10 sm:w-10">
                    @if($type === 'danger')
                        <svg class="h-6 w-6 {{ $typeClasses['icon'] }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                    @elseif($type === 'warning')
                        <svg class="h-6 w-6 {{ $typeClasses['icon'] }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                    @else
                        <svg class="h-6 w-6 {{ $typeClasses['icon'] }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                        </svg>
                    @endif
                </div>
                
                <!-- Content -->
                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                    <h3 class="text-base font-semibold leading-6 text-ink-900 dark:text-parchment-100" id="modal-title">
                        {{ $title }}
                    </h3>
                    <div class="mt-2">
                        <p class="text-sm text-ink-500 dark:text-parchment-400">
                            {{ $message }}
                        </p>
                        {{ $slot }}
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                <button @click="
                    if (action) {
                        if (typeof action === 'function') {
                            action();
                        } else if (typeof action === 'string') {
                            $dispatch(action);
                        }
                    }
                    if (resolve) resolve(true);
                    show = false;
                "
                type="button"
                class="inline-flex w-full justify-center rounded-md px-3 py-2 text-sm font-semibold shadow-sm sm:ml-3 sm:w-auto {{ $typeClasses['button'] }} focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-ink-800">
                    {{ $confirmText }}
                </button>
                
                <button @click="
                    if (resolve) resolve(false);
                    show = false;
                "
                type="button"
                class="mt-3 inline-flex w-full justify-center rounded-md bg-white dark:bg-ink-700 px-3 py-2 text-sm font-semibold text-ink-900 dark:text-parchment-100 shadow-sm ring-1 ring-inset ring-parchment-300 dark:ring-ink-600 hover:bg-parchment-50 dark:hover:bg-ink-600 sm:mt-0 sm:w-auto focus:outline-none focus:ring-2 focus:ring-quill-500 focus:ring-offset-2 dark:focus:ring-offset-ink-800">
                    {{ $cancelText }}
                </button>
            </div>
        </div>
    </div>
</div>