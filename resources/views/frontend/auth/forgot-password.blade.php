@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => 'Forgot Password'])

    <div class="auth-area py-120">
        <div class="container">
            <div class="col-md-5 mx-auto">

                <div class="auth-form">

                    <div class="auth-header">
                        <p class="mt-3">
                          Enter your email to receive a password reset link.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <div class="form-icon">
                                <i class="far fa-envelope"></i>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Your Email Address"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus>

                                @error('email')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="auth-btn">
                            <button type="submit" class="theme-btn w-100">
                                <span class="far fa-key"></span>
                                Send Reset Link
                            </button>
                        </div>

                    </form>

                    <div class="auth-bottom mt-4">
                        <p class="auth-bottom-text">
                            Remember your password?
                            <a href="{{ route('login') }}">Back to Login</a>
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection