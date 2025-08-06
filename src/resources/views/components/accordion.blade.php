@props([
    'multiple' => false, // Allow multiple items to be open at once
    'variant' => 'default', // default, bordered, flush
])

@php
$containerClasses = match($variant) {
    'bordered' => 'border border-parchment-200 dark:border-ink-700 rounded-lg divide-y divide-parchment-200 dark:divide-ink-700',
    'flush' => 'divide-y divide-parchment-200 dark:divide-ink-700',
    default => 'space-y-2',
};
@endphp

<div x-data="{
    openItems: {},
    multiple: {{ $multiple ? 'true' : 'false' }},
    toggle(id) {
        if (this.multiple) {
            this.openItems[id] = !this.openItems[id];
        } else {
            // Close all other items first
            let wasOpen = this.openItems[id];
            this.openItems = {};
            this.openItems[id] = !wasOpen;
        }
    }
}" class="{{ $containerClasses }}">
    {{ $slot }}
</div>