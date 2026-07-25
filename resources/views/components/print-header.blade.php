<div class="print-brand-header hidden print:block">
    <div class="mb-6 border-b-2 border-brand-600 pb-4 text-center">
        <p class="text-xl font-bold text-brand-700">{{ $appSettings['company_name'] ?? $brand['name']['ar'] }}</p>
        <p class="text-sm text-ink-600">{{ $appSettings['company_name_en'] ?? $brand['name']['en'] }}</p>
        <p class="text-xs text-ink-500">{{ $brand['tagline']['ar'] }}</p>
        @isset($printTitle)
            <p class="mt-3 text-base font-bold text-ink-900">{{ $printTitle }}</p>
        @endisset
        <p class="mt-1 text-xs text-ink-400">{{ now()->format('Y/m/d H:i') }}</p>
    </div>
</div>
