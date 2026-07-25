@extends('layouts.app')

@section('title', 'سجل النشاط')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">سجل النشاط</h1>
    <p class="text-sm text-gray-500">تتبع جميع العمليات في النظام</p>
</div>

<form method="GET" class="mb-4">
    <div class="flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث..." class="form-input max-w-md">
        <button type="submit" class="btn-secondary">بحث</button>
    </div>
</form>

<div class="card">
    <div class="space-y-4">
        @forelse ($logs as $log)
            <div class="flex items-start gap-4 border-b pb-4 last:border-0 dark:border-gray-700">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-100 text-primary-600 dark:bg-primary-900/30">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex-1">
                    <p class="font-medium">{{ $log->description }}</p>
                    <p class="text-xs text-gray-500">{{ $log->action }} — {{ $log->user?->name ?? 'النظام' }} — {{ $log->created_at->format('Y/m/d H:i') }}</p>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500">لا توجد سجلات</p>
        @endforelse
    </div>
</div>

<div class="mt-4">{{ $logs->links() }}</div>
@endsection
