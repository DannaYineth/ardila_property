@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'ui-press inline-flex items-center justify-center gap-2 font-semibold rounded-lg cursor-pointer select-none disabled:opacity-50 disabled:cursor-not-allowed';
    $sizes = [
        'sm' => 'px-3 py-2 text-xs min-h-[40px]',
        'md' => 'px-4 py-2.5 text-sm min-h-[44px]',
        'lg' => 'px-5 py-3 text-sm min-h-[44px]',
    ];
    $variants = [
        'primary' => 'bg-[#101C2C] text-white hover:bg-[#192B42] dark:bg-[#D4B483] dark:text-[#0B111A] dark:hover:bg-[#E1C598]',
        'secondary' => 'bg-[var(--surface-card)] text-[var(--text-primary)] border border-[var(--border-strong)] hover:bg-[var(--surface-subtle)]',
        'emerald' => 'bg-[#168575] text-white hover:bg-[#127063]',
        'danger' => 'bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 dark:bg-red-950/40 dark:text-red-300 dark:border-red-900/60',
        'ghost' => 'text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--surface-muted)]',
    ];
    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
