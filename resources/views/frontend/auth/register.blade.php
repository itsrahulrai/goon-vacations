@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => 'Create Account'])

    <div class="auth-area py-120">
        <div class="container">
            <div class="col-lg-5 col-md-8 mx-auto">

                <div class="auth-form">

                    <div class="auth-header">

                        {{-- <img src="{{ media(setting('logo'), 'assets/img/logo/logo2.png') }}" alt="{{ setting('site_name') }}"> --}}

                        <h3>Create Account</h3>

                    <p>Create your account to start your journey.</p>

                    </div>

                    <form action="{{ route('register') }}" method="POST">

                        @csrf

                        <div class="form-group">

                            <div class="form-icon">

                                <i class="far fa-user"></i>

                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Full Name"
                                    value="{{ old('name') }}">

                            </div>

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        <div class="form-group">

                            <div class="form-icon">

                                <i class="far fa-phone"></i>

                                <input type="text" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror" placeholder="Phone Number"
                                    value="{{ old('phone') }}">

                            </div>

                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        <div class="form-group">

                            <div class="form-icon">

                                <i class="far fa-envelope"></i>

                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Email Address"
                                    value="{{ old('email') }}">

                            </div>

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        <div class="form-group">

                            <div class="form-icon">

                                <i class="far fa-lock"></i>

                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Password">

                                <span class="password-view">
                                    <i class="far fa-eye-slash"></i>
                                </span>

                            </div>

                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>


                        <div class="form-group">

                            <div class="form-icon">

                                <i class="far fa-lock"></i>

                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Confirm Password">

                            </div>

                        </div>


                        <div class="auth-group">

                            <div class="form-check">

                                <input class="form-check-input" type="checkbox" id="agree" required>

                                <label class="form-check-label" for="agree">

                                    I agree with the

                                    <a href="" class="auth-group-link">

                                        Terms & Conditions

                                    </a>

                                </label>

                            </div>

                        </div>


                        <div class="auth-btn">

                            <button type="submit" class="theme-btn">

                                <span class="far fa-paper-plane"></span>

                                Create Account

                            </button>

                        </div>

                    </form>


                    <div class="auth-bottom">

                        <p class="auth-bottom-text">

                            Already have an account?

                            <a href="{{ route('login') }}">

                                Login

                            </a>

                        </p>

                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection
