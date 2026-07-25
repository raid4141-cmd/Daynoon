@props(['label', 'accent' => false])

<div {{ $attributes->merge(['class' => $accent ? 'stat-card-accent' : 'stat-card']) }}>
    <p class="section-label">{{ $label }}</p>
    <div class="mt-4">{{ $slot }}</div>
</div>
