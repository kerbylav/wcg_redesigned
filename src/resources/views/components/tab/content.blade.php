@props([
    'tab',
])

<div x-show="activeTab === '{{ $tab }}'"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 translate-y-1"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-1"
     role="tabpanel"
     :aria-hidden="activeTab !== '{{ $tab }}'"
     {{ $attributes->merge(['class' => 'focus:outline-none']) }}
     tabindex="0">
    {{ $slot }}
</div>