@extends('layouts.minimal')

@section('title', 'خطأ في الخادم')

@section('heading', '500')

@section('message', 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى لاحقاً.')

@section('actions')
    <a href="{{ url('/') }}" class="btn-primary">العودة للرئيسية</a>
@endsection
