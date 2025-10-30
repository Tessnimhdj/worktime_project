@extends('layouts.guest')

@push('styles')
    <style>
        body {
            background-color: rgb(247, 108, 108);
            background-image: url("{{ asset('assets/images/bkimage.png') }}");
            background-size: ;
            background-position: bottom right;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .bg-overlay {
            background-color: rgba(255, 0, 0, 0.05);
            /* أحمر فاتح جداً */
            color: #8B0000;
            /* أحمر داكن */
        }

        .navbar-custom {
            background-color: #FFCDD2;
            /* أحمر خفيف */
        }

        .btn-custom {
            background-color: #E57373;
            /* أحمر متوسط */
            border: none;
            color: white;
        }

        .btn-custom-outline {
            background-color: transparent;
            border: 2px solid #E57373;
            color: #E57373;
        }

        .btn-custom:hover,
        .btn-custom-outline:hover {
            background-color: #C62828;
            color: white;
            border-color: #C62828;
        }

        .custom-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding-left: 5%;
        }
    </style>
@endpush

@section('title', 'مرحباً بك')

@section('content')
    {{-- نافبار بسيط --}}
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom px-4">
        <div class="container-fluid">
            <a class="navbar-brand text-danger fw-bold" href="#">المنصة التعليمية</a>
            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-custom me-2">تسجيل الدخول</a>
                <a href="{{ route('register') }}" class="btn btn-custom-outline">تسجيل</a>
            </div>
        </div>
    </nav>

    <div class="custom-container">
        <div class="text-center bg-overlay p-5 rounded shadow">
            <h1 class="mb-4">مرحباً بك</h1>
            <p class="lead">نرحب بك في منصتنا التعليمية.</p>
        </div>
    </div>
@endsection
