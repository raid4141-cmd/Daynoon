@extends('layouts.app')

@section('title', 'إضافة عميل')

@section('content')
<x-page-header title="إضافة عميل جديد" subtitle="أدخل بيانات العميل الأساسية" />

<div class="card max-w-2xl animate-fade-in">
    <form method="POST" action="{{ route('customers.store') }}" class="space-y-4">
        @csrf
        @include('customers._form')
        <div class="flex gap-2 border-t border-gray-100 pt-6 dark:border-gray-700/80">
            <button type="submit" class="btn-primary">حفظ</button>
            <a href="{{ route('customers.index') }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
