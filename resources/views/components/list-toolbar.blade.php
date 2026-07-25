@props(['filters' => [], 'filterKeys' => [], 'results' => null])

<form method="GET" class="filter-bar" data-filter-form>
    <div class="grid w-full gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2 lg:col-span-1">
            <label class="form-label">بحث</label>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث..." class="form-input">
        </div>
        {{ $filters }}
    </div>
    <div class="flex w-full flex-wrap items-center gap-2 border-t border-ink-100/80 pt-4 dark:border-white/5">
        <button type="submit" class="btn-primary !min-h-10 !px-4 !py-2 text-xs">تطبيق</button>
        @if (\App\Support\ListQuery::hasFilters(array_merge(['q'], $filterKeys)))
            <a href="{{ url()->current() }}" class="btn-secondary !min-h-10 !px-4 !py-2 text-xs">مسح التصفية</a>
        @endif
        @if ($results)
            <span class="mr-auto text-xs text-ink-400">{{ $results }}</span>
        @endif
    </div>
</form>
