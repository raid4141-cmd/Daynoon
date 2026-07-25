@extends('layouts.minimal')

@section('title', 'الصفحة غير موجودة')

@section('heading', '404')

@section('message', 'الصفحة التي تبحث عنها غير موجودة أو تم نقلها.')

@section('actions')
    <a href="{{ url('/') }}" class="btn-primary">العودة للرئيسية</a>
    <a href="{{ route('login') }}" class="btn-secondary">تسجيل الدخول</a>
@endsection
