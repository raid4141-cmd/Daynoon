<div class="print-brand-header hidden print:block">
    <div class="mb-4 border-b border-gray-300 pb-3 text-center">
        <p class="text-lg font-bold text-primary-600">{{ $appSettings['company_name'] ?? $brand['name']['ar'] }}</p>
        <p class="text-sm text-gray-600">{{ $appSettings['company_name_en'] ?? $brand['name']['en'] }} — {{ $brand['tagline']['ar'] }}</p>
        @isset($printTitle)
            <p class="mt-1 text-sm font-medium">{{ $printTitle }}</p>
        @endisset
        <p class="mt-1 text-xs text-gray-500">{{ now()->format('Y/m/d H:i') }}</p>
    </div>
</div>
