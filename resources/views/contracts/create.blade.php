@extends('layouts.app')

@section('title', 'عقد جديد')

@section('content')
<x-page-header title="إنشاء عقد جديد" subtitle="حدد العميل وشروط الأقساط" />

<div class="card max-w-3xl animate-fade-in">
    <form method="POST" action="{{ route('contracts.store') }}" class="space-y-4">
        @csrf
        @include('contracts._form', ['customers' => $customers, 'selectedCustomer' => $selectedCustomer])
        <div class="flex gap-2 border-t border-gray-100 pt-6 dark:border-gray-700/80">
            <button type="submit" class="btn-primary">إنشاء العقد</button>
            <a href="{{ route('contracts.index') }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
