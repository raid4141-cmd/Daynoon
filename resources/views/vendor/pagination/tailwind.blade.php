@if ($paginator->hasPages())
    <nav class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="text-sm font-medium text-gray-500">
            عرض {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} من {{ $paginator->total() }}
        </div>
        <div class="flex flex-wrap gap-1">
            @if ($paginator->onFirstPage())
                <span class="rounded-xl px-3 py-2 text-sm font-medium text-gray-400">السابق</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-primary-600 transition-colors hover:bg-primary-50 dark:hover:bg-primary-900/20">السابق</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="rounded-xl bg-gradient-to-l from-primary-600 to-primary-500 px-3.5 py-2 text-sm font-bold text-white shadow-sm">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-gray-600 transition-colors hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-primary-600 transition-colors hover:bg-primary-50 dark:hover:bg-primary-900/20">التالي</a>
            @else
                <span class="rounded-xl px-3 py-2 text-sm font-medium text-gray-400">التالي</span>
            @endif
        </div>
    </nav>
@endif
