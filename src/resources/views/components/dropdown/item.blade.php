@props([
    'href' => null,
    'icon' => null,
    'danger' => false,
    'disabled' => false,
])

@php
$baseClasses = 'flex items-center w-full px-4 py-2 text-sm text-left transition-colors duration-150';
$colorClasses = $danger 
    ? 'text-error-700 dark:text-error-300 hover:bg-error-50 dark:hover:bg-error-900/20 focus:bg-error-50 dark:focus:bg-error-900/20'
    : 'text-ink-700 dark:text-parchment-200 hover:bg-parchment-50 dark:hover:bg-ink-700/50 focus:bg-parchment-50 dark:focus:bg-ink-700/50';
$disabledClasses = $disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer focus:outline-none';
$classes = $baseClasses . ' ' . $colorClasses . ' ' . $disabledClasses;
@endphp

@if($href && !$disabled)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <div class="flex-shrink-0 mr-3">
                {!! $icon !!}
            </div>
        @endif
        <div class="flex-1">
            {{ $slot }}
        </div>
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes, 'disabled' => $disabled]) }}>
        @if($icon)
            <div class="flex-shrink-0 mr-3">
                {!! $icon !!}
            </div>
        @endif
        <div class="flex-1">
            {{ $slot }}
        </div>
    </button>
@endif