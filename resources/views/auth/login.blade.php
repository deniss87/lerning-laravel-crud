@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <h1 class="auth-title">Sign in</h1>

        @if ($errors->any())
            <div class="auth-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="auth-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="auth-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="auth-group">
                <label>
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
            </div>

            <div class="auth-actions">
                <button class="auth-button" type="submit">
                    Sign in
                </button>
            </div>
        </form>

        <div class="auth-footer">
            Don’t have an account?
            <a href="{{ route('register') }}">Sign up</a>
        </div>
    </div>
</div>
@endsection
