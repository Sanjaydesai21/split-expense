@extends('layout')

@section('content')
<style>
    body {
        background-color: #f9f9f9;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
        padding: 20px;
    }

    .login-card {
        background-color: #fff;
        border-radius: 15px;
        padding: 40px 30px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .login-card h2 {
        font-size: 28px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #444;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        font-size: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-bottom: 18px;
        transition: border 0.3s;
    }

    .form-control:focus {
        border-color: #ff6600;
        outline: none;
    }

    .btn-primary {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        background-color: #ff6600;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-primary:hover {
        background-color: #e65c00;
    }

    .text-center {
        text-align: center;
        margin-top: 18px;
        font-size: 14px;
    }

    .text-center a {
        color: #ff6600;
        text-decoration: none;
        font-weight: 500;
    }

    .text-center a:hover {
        text-decoration: underline;
    }

    .alert-danger {
        background-color: #ffe6e6;
        color: #d8000c;
        padding: 10px 15px;
        border-radius: 6px;
        margin-bottom: 15px;
        font-size: 14px;
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        <h2>Login</h2>

        @if(session('error'))
        <div class="alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" name="email" required autofocus>

            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>

            <button type="submit" class="btn-primary">Login</button>

            <p class="text-center">Don't have an account?
                <a href="{{ route('register') }}">Register here</a>
            </p>
        </form>
    </div>
</div>
@endsection