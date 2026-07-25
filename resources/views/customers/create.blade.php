@extends('layouts.app')

@section('title', 'إضافة عميل')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">إضافة عميل جديد</h1>
</div>

<div class="card max-w-2xl">
    <form method="POST" action="{{ route('customers.store') }}" class="space-y-4">
        @csrf
        @include('customers._form')
        <div class="flex gap-2 pt-4">
            <button type="submit" class="btn-primary">حفظ</button>
            <a href="{{ route('customers.index') }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
