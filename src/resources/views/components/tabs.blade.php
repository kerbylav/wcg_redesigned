@props([
    'defaultTab' => null,
    'variant' => 'default', // default, pills, underline
])

@php
$tabListClasses = match($variant) {
    'pills' => 'flex space-x-1 rounded-lg bg-parchment-100 dark:bg-ink-800 p-1',
    'underline' => 'flex space-x-8 border-b border-parchment-200 dark:border-ink-700',
    default => 'flex space-x-1 bg-parchment-100 dark:bg-ink-800 rounded-lg p-1',
};
@endphp

<div x-data="{
    activeTab: '{{ $defaultTab }}',
    tabs: {},
    init() {
        // Set first tab as active if no default specified
        if (!this.activeTab) {
            this.activeTab = Object.keys(this.tabs)[0];
        }
    }
}" class="w-full">
    <!-- Tab Navigation -->
    <div class="{{ $tabListClasses }}" role="tablist">
        {{ $navigation ?? '' }}
    </div>

    <!-- Tab Content -->
    <div class="mt-6">
        {{ $slot }}
    </div>
</div>