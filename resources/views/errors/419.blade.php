@extends('layouts.minimal')

@section('title', 'انتهت الجلسة')

@section('heading', '419')

@section('message', 'انتهت صلاحية الجلسة. يرجى تحديث الصفحة وتسجيل الدخول مرة أخرى.')

@section('actions')
    <a href="{{ route('login') }}" class="btn-primary">تسجيل الدخول</a>
@endsection
