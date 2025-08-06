@props([
    'position' => 'top-right', // top-right, top-left, bottom-right, bottom-left, top-center, bottom-center
])

@php
$positionClasses = match($position) {
    'top-left' => 'top-4 left-4',
    'top-center' => 'top-4 left-1/2 transform -translate-x-1/2',
    'top-right' => 'top-4 right-4',
    'bottom-left' => 'bottom-4 left-4',
    'bottom-center' => 'bottom-4 left-1/2 transform -translate-x-1/2',
    'bottom-right' => 'bottom-4 right-4',
    default => 'top-4 right-4',
};

$enterDirection = match($position) {
    'top-left', 'bottom-left' => 'translate-x-full',
    'top-right', 'bottom-right' => 'translate-x-full',
    'top-center', 'bottom-center' => 'translate-y-2',
    default => 'translate-x-full',
};
@endphp

<div x-data="{
    notifications: [],
    add(notification) {
        notification.id = Date.now();
        this.notifications.push(notification);
        this.autoRemove(notification.id, notification.duration || 5000);
    },
    remove(id) {
        this.notifications = this.notifications.filter(notification => notification.id !== id);
    },
    autoRemove(id, duration) {
        if (duration > 0) {
            setTimeout(() => this.remove(id), duration);
        }
    }
}"
@notify.window="add($event.detail)"
class="fixed {{ $positionClasses }} z-50 max-w-sm w-full pointer-events-none">
    
    <template x-for="notification in notifications" :key="notification.id">
        <div class="mb-3 pointer-events-auto"
             x-transition:enter="transform transition ease-out duration-300"
             x-transition:enter-start="opacity-0 {{ $enterDirection }}"
             x-transition:enter-end="opacity-100 translate-x-0 translate-y-0"
             x-transition:leave="transform transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0 translate-y-0"
             x-transition:leave-end="opacity-0 {{ $enterDirection }}">
            
            <div class="bg-white dark:bg-ink-800 rounded-lg shadow-lg border border-parchment-200 dark:border-ink-700 overflow-hidden"
                 :class="{
                    'border-l-4 border-l-success-500': notification.type === 'success',
                    'border-l-4 border-l-error-500': notification.type === 'error',
                    'border-l-4 border-l-warning-500': notification.type === 'warning',
                    'border-l-4 border-l-info-500': notification.type === 'info'
                 }">
                
                <div class="p-4">
                    <div class="flex items-start">
                        <!-- Icon -->
                        <div class="flex-shrink-0">
                            <template x-if="notification.type === 'success'">
                                <svg class="w-5 h-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </template>
                            <template x-if="notification.type === 'error'">
                                <svg class="w-5 h-5 text-error-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            </template>
                            <template x-if="notification.type === 'warning'">
                                <svg class="w-5 h-5 text-warning-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </template>
                            <template x-if="notification.type === 'info'">
                                <svg class="w-5 h-5 text-info-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                            </template>
                        </div>
                        
                        <!-- Content -->
                        <div class="ml-3 flex-1">
                            <template x-if="notification.title">
                                <p class="text-sm font-semibold text-ink-900 dark:text-parchment-100" x-text="notification.title"></p>
                            </template>
                            <p class="text-sm text-ink-700 dark:text-parchment-200" 
                               :class="{ 'mt-1': notification.title }"
                               x-text="notification.message"></p>
                        </div>
                        
                        <!-- Close Button -->
                        <div class="ml-4 flex-shrink-0">
                            <button @click="remove(notification.id)"
                                    class="inline-flex text-ink-400 hover:text-ink-600 dark:text-parchment-400 dark:hover:text-parchment-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-quill-500 dark:focus:ring-offset-ink-800 rounded">
                                <span class="sr-only">Закрыть</span>
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>