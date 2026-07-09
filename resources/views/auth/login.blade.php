@extends('layouts.auth') <!-- Uses a clean, header/sidebar-free layout -->

@section('content')
<div class="auth-container">
    <!-- Top Brand Header -->
    <div class="auth-brand">
        <div class="auth-logo-box">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>
        <span class="auth-brand-name">FocusFlow</span>
    </div>

    <!-- Login Box Card -->
    <div class="auth-card">
        <h2 class="auth-title">LOGIN</h2>
        
        <div class="auth-avatar-circle">
            <i class="bi bi-person-fill"></i>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <!-- Email Input Group -->
            <div class="auth-input-group">
                <span class="auth-input-icon"><i class="bi bi-person"></i></span>
                <input type="email" name="email" placeholder="EMAIL ADDRESS" value="{{ old('email') }}" required autocomplete="email" autofocus>
            </div>
            @error('email')
                <span class="auth-error-text">{{ $message }}</span>
            @enderror

            <!-- Password Input Group -->
            <div class="auth-input-group mt-3">
                <span class="auth-input-icon"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" placeholder="PASSWORD" required autocomplete="current-password">
            </div>
            @error('password')
                <span class="auth-error-text">{{ $message }}</span>
            @enderror

            <!-- Action Button -->
            <button type="submit" class="auth-submit-btn mt-4">Login now</button>
        </form>

        <!-- Dynamic Context Redirection Link -->
        <div class="auth-footer-text mt-4">
            DON'T HAVE AN ACCOUNT? <a href="{{ route('register') }}">SIGN UP</a>
        </div>
    </div>
</div>
@endsection