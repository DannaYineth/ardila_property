@props(['compact' => false, 'inverse' => false])

<span {{ $attributes->class(['inline-flex items-center gap-3 min-w-0']) }}>
    <img src="{{ asset($inverse ? 'brand/monogram-dark.svg' : 'brand/monogram-light.svg') }}" width="36" height="36" alt="" class="shrink-0" aria-hidden="true">
    @unless ($compact)
        <span class="sidebar-label min-w-0">
            <span class="block text-sm font-semibold tracking-tight {{ $inverse ? 'text-white' : 'text-[var(--text-primary)]' }}">Ardila Property</span>
            <span class="block text-[10px] leading-relaxed {{ $inverse ? 'text-[#CBD5E1]' : 'text-[var(--text-muted)]' }}">Real Estate Intelligence</span>
        </span>
    @endunless
</span>
