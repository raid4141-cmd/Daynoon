@extends('layouts.app')

@section('title', 'تعديل عقد')

@section('content')
<x-page-header :title="'تعديل العقد: ' . $contract->contract_number" subtitle="تحديث بيانات العقد" />

<div class="card max-w-3xl animate-fade-in">
    <form method="POST" action="{{ route('contracts.update', $contract) }}" class="space-y-4">
        @csrf @method('PUT')
        @include('contracts._form', ['contract' => $contract, 'customers' => $customers])
        <div class="flex gap-2 border-t border-gray-100 pt-6 dark:border-gray-700/80">
            <button type="submit" class="btn-primary">تحديث</button>
            <a href="{{ route('contracts.show', $contract) }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
