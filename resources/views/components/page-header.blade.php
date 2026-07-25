@props(['title', 'subtitle' => null])

<header {{ $attributes->merge(['class' => 'page-header']) }}>
    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
        <div class="animate-slide-up">
            <p class="section-label mb-3">{{ $eyebrow ?? 'المشترك' }}</p>
            <h1 class="page-title">{{ $title }}</h1>
            @if ($subtitle)
                <p class="page-subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        @if (isset($actions))
            <div class="flex shrink-0 flex-wrap items-center gap-3 animate-slide-up stagger-2">
                {{ $actions }}
            </div>
        @endif
    </div>
</header>
