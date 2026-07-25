@extends('layouts.app')

@section('title', 'تعديل عميل')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">تعديل: {{ $customer->name }}</h1>
</div>

<div class="card max-w-2xl">
    <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-4">
        @csrf @method('PUT')
        @include('customers._form', ['customer' => $customer])
        <div class="flex gap-2 pt-4">
            <button type="submit" class="btn-primary">تحديث</button>
            <a href="{{ route('customers.show', $customer) }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
