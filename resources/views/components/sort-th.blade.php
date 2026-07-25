@props(['column', 'label'])

@php
    $sort = request('sort');
    $dir = request('dir', 'desc');
    $active = $sort === $column;
    $nextDir = ($active && $dir === 'asc') ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(array_merge(request()->except(['page']), ['sort' => $column, 'dir' => $nextDir]));
@endphp

<th {{ $attributes->merge(['class' => 'data-table-th']) }}>
    <a href="{{ $url }}" class="group inline-flex items-center gap-1 transition-colors hover:text-brand-600 dark:hover:text-brand-400 {{ $active ? 'text-brand-600 dark:text-brand-400' : '' }}">
        {{ $label }}
        @if ($active)
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                @if ($dir === 'asc')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                @else
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                @endif
            </svg>
        @else
            <svg class="h-3.5 w-3.5 opacity-0 transition-opacity group-hover:opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
        @endif
    </a>
</th>
