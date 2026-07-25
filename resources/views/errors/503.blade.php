@extends('layouts.minimal')

@section('title', 'الصيانة')

@section('heading', '503')

@section('message', 'التطبيق قيد الصيانة حالياً. سنعود قريباً.')

@section('actions')
    <a href="{{ url('/') }}" class="btn-primary">إعادة المحاولة</a>
@endsection
