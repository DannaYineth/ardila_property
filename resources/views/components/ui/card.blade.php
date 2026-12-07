@props([
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => "surface-card rounded-2xl {$padding}"]) }}>
    {{ $slot }}
</div>
