@props(['amount', 'currency' => null])

@php
    $currency = $currency ?? ($appSettings['currency'] ?? 'ر.س');
@endphp

<span {{ $attributes->merge(['class' => 'tabular-nums']) }}>{{ number_format((float) $amount, 2) }} {{ $currency }}</span>
