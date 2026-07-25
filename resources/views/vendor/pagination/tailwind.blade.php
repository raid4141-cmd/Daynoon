@if ($paginator->hasPages())
    <nav class="flex items-center justify-between">
        <div class="text-sm text-gray-500">
            عرض {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} من {{ $paginator->total() }}
        </div>
        <div class="flex gap-1">
            @if ($paginator->onFirstPage())
                <span class="rounded-lg px-3 py-1 text-sm text-gray-400">السابق</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-lg px-3 py-1 text-sm text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20">السابق</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="rounded-lg bg-primary-600 px-3 py-1 text-sm text-white">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="rounded-lg px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-lg px-3 py-1 text-sm text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/20">التالي</a>
            @else
                <span class="rounded-lg px-3 py-1 text-sm text-gray-400">التالي</span>
            @endif
        </div>
    </nav>
@endif
