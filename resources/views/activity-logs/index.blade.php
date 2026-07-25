@extends('layouts.app')

@section('title', 'سجل النشاط')

@section('content')
<x-page-header title="سجل النشاط" subtitle="تتبع جميع العمليات في النظام" />

<x-list-toolbar :filterKeys="['q', 'action', 'from', 'to', 'sort', 'dir']" results="{{ $logs->total() }} نتيجة">
    <x-slot:filters>
        <div><label class="form-label">نوع الإجراء</label><input type="text" name="action" value="{{ request('action') }}" placeholder="customer.created" class="form-input"></div>
        <div><label class="form-label">من</label><input type="date" name="from" value="{{ request('from') }}" class="form-input"></div>
        <div><label class="form-label">إلى</label><input type="date" name="to" value="{{ request('to') }}" class="form-input"></div>
    </x-slot:filters>
</x-list-toolbar>

<div class="card">
    <div class="space-y-1">
        @forelse ($logs as $log)
            <div class="flex items-start gap-4 rounded-2xl p-4 transition-colors hover:bg-brand-500/[0.03]">
                <div class="icon-box-primary !h-10 !w-10"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold">{{ $log->description }}</p>
                    <p class="mt-1 text-xs text-ink-400">{{ $log->action }} · {{ $log->user?->name ?? 'النظام' }} · {{ $log->created_at->format('Y/m/d H:i') }}</p>
                </div>
            </div>
        @empty
            <x-empty-state title="لا توجد سجلات" message="ستظهر هنا جميع العمليات التي تتم في النظام." />
        @endforelse
    </div>
</div>
<div class="mt-8">{{ $logs->links() }}</div>
@endsection
