@props([
    'tab',
    'variant' => 'default', // default, pills, underline
    'icon' => null,
])

@php
$buttonClasses = match($variant) {
    'pills' => 'relative inline-flex items-center justify-center rounded-md px-3 py-2 text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:ring-offset-2 dark:focus:ring-offset-ink-800',
    'underline' => 'relative inline-flex items-center py-2 px-1 text-sm font-medium transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:ring-offset-2 dark:focus:ring-offset-ink-900',
    default => 'relative inline-flex items-center justify-center rounded-md px-3 py-2 text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-quill-500 focus:ring-offset-2 dark:focus:ring-offset-ink-800',
};

$activeClasses = match($variant) {
    'pills' => 'bg-white dark:bg-ink-700 text-ink-900 dark:text-parchment-100 shadow-sm',
    'underline' => 'text-quill-600 dark:text-quill-400 border-b-2 border-quill-600 dark:border-quill-400',
    default => 'bg-white dark:bg-ink-700 text-ink-900 dark:text-parchment-100 shadow-sm',
};

$inactiveClasses = match($variant) {
    'pills' => 'text-ink-600 dark:text-parchment-300 hover:text-ink-900 dark:hover:text-parchment-100 hover:bg-white/50 dark:hover:bg-ink-700/50',
    'underline' => 'text-ink-500 dark:text-parchment-400 hover:text-ink-700 dark:hover:text-parchment-200 border-b-2 border-transparent hover:border-parchment-300 dark:hover:border-ink-600',
    default => 'text-ink-600 dark:text-parchment-300 hover:text-ink-900 dark:hover:text-parchment-100 hover:bg-white/50 dark:hover:bg-ink-700/50',
};
@endphp

<button @click="activeTab = '{{ $tab }}'; tabs['{{ $tab }}'] = true"
        :class="activeTab === '{{ $tab }}' ? '{{ $activeClasses }}' : '{{ $inactiveClasses }}'"
        class="{{ $buttonClasses }}"
        role="tab"
        :aria-selected="activeTab === '{{ $tab }}'"
        {{ $attributes }}>
    
    @if($icon)
        <div class="mr-2 flex-shrink-0">
            {!! $icon !!}
        </div>
    @endif
    
    {{ $slot }}
    
    @if($variant === 'underline')
        <!-- Active indicator for underline variant -->
        <span x-show="activeTab === '{{ $tab }}'"
              class="absolute inset-x-0 bottom-0 h-0.5 bg-quill-600 dark:bg-quill-400"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="scale-x-0"
              x-transition:enter-end="scale-x-100"></span>
    @endif
</button>