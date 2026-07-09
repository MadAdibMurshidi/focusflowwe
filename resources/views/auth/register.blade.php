@extends('layouts.auth')

@section('content')
<div class="auth-container">
    <!-- Top Brand Header -->
    <div class="auth-brand">
        <div class="auth-logo-box">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>
        <span class="auth-brand-name">FocusFlow</span>
    </div>

    <!-- Register Box Card -->
    <div class="auth-card">
        <h2 class="auth-title">REGISTER</h2>
        
        <div class="auth-avatar-circle">
            <i class="bi bi-person-plus-fill"></i>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <!-- Name Input Group -->
            <div class="auth-input-group">
                <span class="auth-input-icon"><i class="bi bi-card-text"></i></span>
                <input type="text" name="name" placeholder="FULL NAME" value="{{ old('name') }}" required autocomplete="name" autofocus>
            </div>
            @error('name')
                <span class="auth-error-text">{{ $message }}</span>
            @enderror
            
            <!-- Email Input Group -->
            <div class="auth-input-group mt-3">
                <span class="auth-input-icon"><i class="bi bi-person"></i></span>
                <input type="email" name="email" placeholder="EMAIL ADDRESS" value="{{ old('email') }}" required autocomplete="email">
            </div>
            @error('email')
                <span class="auth-error-text">{{ $message }}</span>
            @enderror

            <!-- Password Input Group -->
            <div class="auth-input-group mt-3">
                <span class="auth-input-icon"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" placeholder="PASSWORD" required autocomplete="new-password">
            </div>
            @error('password')
                <span class="auth-error-text">{{ $message }}</span>
            @enderror

            <!-- Confirm Password Input Group -->
            <div class="auth-input-group mt-3">
                <span class="auth-input-icon"><i class="bi bi-shield-check"></i></span>
                <input type="password" name="password_confirmation" placeholder="CONFIRM PASSWORD" required autocomplete="new-password">
            </div>

            <!-- Action Button -->
            <button type="submit" class="auth-submit-btn mt-4">Register now</button>
        </form>

        <!-- Dynamic Context Redirection Link -->
        <div class="auth-footer-text mt-4">
            ALREADY HAVE AN ACCOUNT? <a href="{{ route('login') }}">SIGN IN</a>
        </div>
    </div>
</div>
@endsection