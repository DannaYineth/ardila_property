@props([
    'icon' => 'inbox',
    'title' => 'Sin registros',
    'description' => '',
])

<div {{ $attributes->merge(['class' => 'py-12 px-6 text-center']) }}>
    <img src="{{ asset('assets/illustrations/'.(in_array($icon, ['search', 'search-x'], true) ? 'empty-search.svg' : 'empty-portfolio.svg')) }}" width="180" height="105" alt="" aria-hidden="true" class="mx-auto mb-4">
    <h3 class="text-sm font-semibold text-[var(--text-primary)]">{{ $title }}</h3>
    @if ($description)
        <p class="text-xs text-[var(--text-muted)] mt-1 max-w-sm mx-auto">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
