@extends('layouts.minimal')

@section('title', 'غير مصرح')

@section('heading', '403')

@section('message', 'ليس لديك صلاحية للوصول إلى هذه الصفحة.')

@section('actions')
    <a href="{{ url('/') }}" class="btn-primary">العودة للرئيسية</a>
@endsection
