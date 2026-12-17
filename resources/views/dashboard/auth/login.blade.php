@extends('dashboard.layouts.login')

@section('title', 'sign in')

@section('content')
    <section id="login">
        <div class="container-fluid">
            <div class="row full-height-vh m-0">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-body login-img">
                                <div class="row m-0">
                                    <div class="col-lg-6 d-lg-block d-none py-2 text-center align-middle">
                                        <img src="{{ asset('assets/admin/img/gallery/login.png') }}" alt="" class="img-fluid mt-5" width="400" height="230">
                                    </div>
                                    <div class="col-lg-6 col-md-12 bg-white px-4 pt-3">
                                        <h4 class="mb-2 card-title">Sign In</h4>
                                        <p class="card-text mb-3">
                                            Welcome back, please login to your account.
                                        </p>

                                        <form method="POST" action="{{ route('admin.login') }}">
                                            @csrf

                                            <div class="form-group">

                                                <input type="text"
                                                       name="identifier"
                                                       value="{{ old('identifier') }}"
                                                       class="form-control {{ $errors->has('identifier') ? 'is-invalid' : '' }}"
                                                       placeholder="Username or Email Address" />

                                                @error('identifier')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="form-group">

                                                <input type="password"
                                                       name="password"
                                                       class="form-control @error('password') is-invalid @enderror"
                                                       placeholder="password" />

                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="d-flex justify-content-between mt-2">
                                                <div class="remember-me">
                                                    <div class="custom-control custom-checkbox custom-control-inline mb-3">

                                                        <input type="checkbox"
                                                               id="customCheckboxInline1"
                                                               name="remember"
                                                               {{ old('remember') ? 'checked' : '' }}
                                                               class="custom-control-input" />

                                                        <label class="custom-control-label" for="customCheckboxInline1">
                                                            remember me
                                                        </label>
                                                    </div>
                                                </div>

                                                {{--<div class="forgot-password-option">
                                                    <a href="{{ route('password.request') }}" class="text-decoration-none text-primary">Forgot your password ?</a>
                                                </div>--}}
                                            </div>

                                            <div class="fg-actions d-flex justify-content-between">
                                                <div class="login-btn">
                                                <!--<button class="btn btn-outline-primary">
                                                        <a href="register-page.html" class="text-decoration-none">Register</a>
                                                    </button>-->
                                                </div>

                                                <div class="recover-pass">
                                                    <button class="btn btn-primary" type="submit">
                                                        sign in
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
