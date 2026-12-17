@props(['compact' => false, 'inverse' => false, 'size' => 40])

<span {{ $attributes->class(['inline-flex items-center gap-3 min-w-0']) }}>
    <img src="{{ asset('brand/ardila-logo.png') }}" width="{{ $size }}" height="{{ $size }}"
         alt="{{ $compact ? 'Ardila Property LLC' : '' }}" @unless ($compact) aria-hidden="true" @endunless
         class="shrink-0 rounded-full ring-1 {{ $inverse ? 'ring-white/25' : 'ring-black/10' }}">
    @unless ($compact)
        <span class="sidebar-label min-w-0">
            <span class="block text-sm font-semibold tracking-tight {{ $inverse ? 'text-white' : 'text-[var(--text-primary)]' }}">Ardila Property</span>
            <span class="block text-[10px] leading-relaxed {{ $inverse ? 'text-[#CBD5E1]' : 'text-[var(--text-muted)]' }}">Real Estate Intelligence</span>
        </span>
    @endunless
</span>
