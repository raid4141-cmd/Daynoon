@extends('layouts.app')

@section('title', 'عقد جديد')

@section('content')
<div class="mb-6"><h1 class="text-2xl font-bold">إنشاء عقد جديد</h1></div>
<div class="card max-w-3xl">
    <form method="POST" action="{{ route('contracts.store') }}" class="space-y-4">
        @csrf
        @include('contracts._form', ['customers' => $customers, 'selectedCustomer' => $selectedCustomer])
        <div class="flex gap-2 pt-4">
            <button type="submit" class="btn-primary">إنشاء العقد</button>
            <a href="{{ route('contracts.index') }}" class="btn-secondary">إلغاء</a>
        </div>
    </form>
</div>
@endsection
