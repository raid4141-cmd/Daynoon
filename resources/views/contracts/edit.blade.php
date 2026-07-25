@extends('layouts.app')

@section('title', 'تعديل عقد')

@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold">تعديل العقد: {{ $contract->contract_number }}</h1></div>
<div class="card max-w-3xl">
    <form method="POST" action="{{ route('contracts.update', $contract) }}" class="space-y-4">
        @csrf @method('PUT')
        @include('contracts._form', ['contract' => $contract, 'customers' => $customers])
        <div class="flex gap-2 pt-4">
            <button type="submit" class="btn-primary">تحديث</button>
            <a href="{{ route('contracts.show', $contract) }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
