@props(['title' => 'لا توجد بيانات', 'message' => null])

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-[1.25rem] bg-gradient-to-br from-brand-500/15 to-brand-600/5 ring-1 ring-brand-500/10">
        <svg class="h-7 w-7 text-brand-500/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
    </div>
    <p class="text-base font-bold text-ink-800 dark:text-ink-200">{{ $title }}</p>
    @if ($message)
        <p class="mt-2 max-w-xs text-sm leading-relaxed text-ink-400">{{ $message }}</p>
    @endif
    @if (isset($action))
        <div class="mt-6">{{ $action }}</div>
    @endif
</div>
