<span {{ $attributes->merge(['class' => 'font-medium tabular-nums']) }}>
    {{ number_format((float) $amount, 2) }} {{ $appSettings['currency'] ?? 'ر.س' }}
</span>
