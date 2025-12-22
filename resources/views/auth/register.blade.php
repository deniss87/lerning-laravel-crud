@extends('layouts.app')

@section('title', 'Sign up')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <h1 class="auth-title">Create account</h1>

        @if ($errors->any())
            <div class="auth-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="auth-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="auth-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="auth-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="auth-group">
                <label>Confirm password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <div class="auth-actions">
                <button class="auth-button" type="submit">
                    Sign up
                </button>
            </div>
        </form>

        <div class="auth-footer">
            Already have an account?
            <a href="{{ route('login') }}">Sign in</a>
        </div>
    </div>
</div>
@endsection
