@extends('layouts.app')

@section('title', 'Login Admin')

@section('styles')
<style>
    body {
        background: linear-gradient(135deg, #1a472a, #2d6a4f);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-card {
        width: 100%;
        max-width: 420px;
        border-radius: 16px;
        padding: 40px;
        background: white;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    .login-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #1a472a, #2d6a4f);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    .btn-login {
        background: linear-gradient(135deg, #1a472a, #2d6a4f);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        width: 100%;
    }
    .btn-login:hover {
        background: linear-gradient(135deg, #2d6a4f, #1a472a);
        color: white;
    }
    .form-control:focus {
        border-color: #2d6a4f;
        box-shadow: 0 0 0 0.2rem rgba(45,106,79,0.25);
    }
</style>
@endsection

@section('content')
<div class="login-card">
    <div class="login-icon">
        <i class="fas fa-mosque fa-2x text-white"></i>
    </div>
    <h4 class="text-center fw-bold mb-1">Selamat Datang</h4>
    <p class="text-center text-muted mb-4">GIS Persebaran Masjid Marelan</p>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" name="email" class="form-control"
                    placeholder="admin@masjid.com" value="{{ old('email') }}" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control"
                    placeholder="••••••••" required>
            </div>
        </div>
        <button type="submit" class="btn btn-login">
            <i class="fas fa-sign-in-alt me-2"></i> Login
        </button>
    </form>
</div>
@endsection