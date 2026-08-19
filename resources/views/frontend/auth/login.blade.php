@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => 'Login'])

    <div class="auth-area py-120">
        <div class="container">
            <div class="col-md-5 mx-auto">
                <div class="auth-form">

                    <div class="auth-header">

                        <p class="mt-3">
                            Welcome back! We're excited to see you again.
                        </p>
                    </div>

                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        {{-- Email --}}
                        <div class="form-group">
                            <div class="form-icon">
                                <i class="far fa-envelope"></i>

                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Your Email"
                                    value="{{ old('email') }}" required autofocus>

                                @error('email')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="form-group">
                            <div class="form-icon">
                                <i class="far fa-key"></i>

                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Your Password"
                                    required>

                                <span class="password-view" onclick="togglePassword()">
                                    <i class="far fa-eye-slash" id="toggleIcon"></i>
                                </span>

                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Remember & Forgot --}}
                        <div class="auth-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                    {{ old('remember') ? 'checked' : '' }}>

                                <label class="form-check-label" for="remember">
                                    Remember Me
                                </label>
                            </div>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="auth-group-link">
                                    Forgot Password?
                                </a>
                            @endif
                        </div>

                        {{-- Login Button --}}
                        <div class="auth-btn">
                            <button type="submit" class="theme-btn w-100">
                                <span class="far fa-sign-in"></span>
                                Login
                            </button>
                        </div>

                    </form>

                    <div class="auth-bottom">
                        <p class="auth-bottom-text">
                            Don't have an account?
                            <a href="{{ route('register') }}">Register.</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
@endpush
