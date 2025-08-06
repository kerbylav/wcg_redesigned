@props([
    'align' => 'left',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white dark:bg-ink-800 border border-parchment-200 dark:border-ink-700',
    'trigger' => null,
])

@php
$alignmentClasses = match ($align) {
    'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'origin-top',
    'right' => 'ltr:origin-top-right rtl:origin-top-left end-0',
    default => 'ltr:origin-top-left rtl:origin-top-right start-0',
};

$widthClasses = match ($width) {
    '48' => 'w-48',
    '56' => 'w-56',
    '64' => 'w-64',
    '72' => 'w-72',
    '80' => 'w-80',
    '96' => 'w-96',
    default => 'w-48',
};
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <!-- Trigger -->
    <div @click="open = ! open" class="cursor-pointer">
        {{ $trigger ?? $slot }}
    </div>

    <!-- Dropdown Content -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute z-50 mt-2 {{ $widthClasses }} rounded-lg shadow-lg {{ $alignmentClasses }}"
         style="display: none;"
         @click="open = false">

        <div class="rounded-lg ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $content ?? '' }}
        </div>
    </div>
</div>