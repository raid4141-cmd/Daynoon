@extends('layouts.app')

@section('title', 'تعديل عميل')

@section('content')
<x-page-header :title="'تعديل: ' . $customer->name" subtitle="تحديث بيانات العميل" />

<div class="card max-w-2xl animate-fade-in">
    <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-4">
        @csrf @method('PUT')
        @include('customers._form', ['customer' => $customer])
        <div class="flex gap-2 border-t border-gray-100 pt-6 dark:border-gray-700/80">
            <button type="submit" class="btn-primary">تحديث</button>
            <a href="{{ route('customers.show', $customer) }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
