@props(['cor' => 'gold'])
@php
    $classes = match ($cor) {
        'red' => 'bg-berry/10 text-berry-dark',
        'green' => 'bg-holly/10 text-holly',
        default => 'bg-gold/20 text-gold-ink',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold $classes"]) }}>
    {{ $slot }}
</span>
