@props([
    'id',
    'title',
    'open' => false,
    'variant' => 'default', // default, bordered, flush
    'icon' => null,
])

@php
$itemClasses = match($variant) {
    'bordered' => '',
    'flush' => '',
    default => 'border border-parchment-200 dark:border-ink-700 rounded-lg bg-white dark:bg-ink-800',
};

$headerClasses = match($variant) {
    'bordered' => 'px-4 py-3',
    'flush' => 'py-3',
    default => 'px-4 py-3',
};

$contentClasses = match($variant) {
    'bordered' => 'px-4 pb-3',
    'flush' => 'pb-3',
    default => 'px-4 pb-3',
};
@endphp

<div x-init="openItems['{{ $id }}'] = {{ $open ? 'true' : 'false' }}" class="{{ $itemClasses }}">
    <!-- Accordion Header -->
    <button @click="toggle('{{ $id }}')"
            class="flex w-full items-center justify-between {{ $headerClasses }} text-left focus:outline-none focus:ring-2 focus:ring-quill-500 focus:ring-offset-2 dark:focus:ring-offset-ink-800 rounded-lg transition-colors duration-200 hover:bg-parchment-50 dark:hover:bg-ink-700/50"
            :aria-expanded="openItems['{{ $id }}']"
            :aria-controls="'accordion-content-{{ $id }}'">
        
        <div class="flex items-center flex-1 min-w-0">
            @if($icon)
                <div class="flex-shrink-0 mr-3">
                    {!! $icon !!}
                </div>
            @endif
            
            <h3 class="text-sm font-semibold text-ink-900 dark:text-parchment-100 truncate">
                {{ $title }}
            </h3>
        </div>
        
        <!-- Expand/Collapse Icon -->
        <div class="ml-4 flex-shrink-0">
            <svg :class="{ 'rotate-180': openItems['{{ $id }}'] }"
                 class="w-5 h-5 text-ink-500 dark:text-parchment-400 transform transition-transform duration-200"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </button>

    <!-- Accordion Content -->
    <div x-show="openItems['{{ $id }}']"
         x-collapse.duration.300ms
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         :id="'accordion-content-{{ $id }}'"
         role="region"
         :aria-labelledby="'accordion-header-{{ $id }}'">
        
        <div class="{{ $contentClasses }}">
            <div class="text-sm text-ink-700 dark:text-parchment-200 leading-relaxed">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>