@props([
    'tone' => 'neutral',
    'dot' => true,
])

@php
    $tones = [
        'neutral' => ['pill' => 'bg-[var(--surface-subtle)] text-[var(--text-primary)] border-[var(--border-hairline)]', 'dot' => 'bg-slate-400'],
        'navy' => ['pill' => 'bg-[#101C2C]/8 text-[#101C2C] border-[#101C2C]/15 dark:bg-sky-500/15 dark:text-sky-200 dark:border-sky-400/20', 'dot' => 'bg-[#101C2C] dark:bg-sky-400'],
        'gold' => ['pill' => 'bg-[#C5A572]/15 text-[#6C5124] border-[#C5A572]/35 dark:bg-[#D4B483]/15 dark:text-[#E7CFA6] dark:border-[#D4B483]/30', 'dot' => 'bg-[#C5A572]'],
        'emerald' => ['pill' => 'bg-[#168575]/12 text-[#0F6357] border-[#168575]/25 dark:bg-[#168575]/20 dark:text-[#5EEAD4] dark:border-[#168575]/35', 'dot' => 'bg-[#168575] dark:bg-[#2DD4BF]'],
        'danger' => ['pill' => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/50 dark:text-red-300 dark:border-red-900/50', 'dot' => 'bg-red-500'],
    ];
    $style = $tones[$tone] ?? $tones['neutral'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border '.$style['pill']]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $style['dot'] }}"></span>
    @endif
    <span>{{ $slot }}</span>
</span>
