@extends('layouts.app')

@section('content')
<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="login-register container">
        <ul class="nav nav-tabs mb-5" id="login_register" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link nav-link_underscore active" id="reset-tab" data-bs-toggle="tab" href="#tab-item-reset"
                    role="tab" aria-controls="tab-item-reset" aria-selected="true">RESET PASSWORD</a>
            </li>
        </ul>
        <div class="tab-content pt-2" id="login_register_tab_content">
            <div class="tab-pane fade show active" id="tab-item-reset" role="tabpanel" aria-labelledby="reset-tab">
                <div class="login-form">
                    <form method="POST" action="{{ route('password.update') }}" name="reset-form" class="needs-validation" novalidate="">
                        @csrf

                        <!-- Email -->
                        <div class="form-floating mb-3">
                            <input id="email" type="email" class="form-control form-control_gray @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email address *">
                            <label for="email">Email address *</label>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="pb-3"></div>

                        <!-- Nomor HP -->
                        <div class="form-floating mb-3">
                            <input id="mobile" type="text" class="form-control form-control_gray @error('mobile') is-invalid @enderror"
                                   name="mobile" value="{{ old('mobile') }}" required placeholder="Nomor HP *">
                            <label for="mobile">Nomor HP *</label>
                            @error('mobile')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="pb-3"></div>

                        <!-- Password Baru -->
                        <div class="form-floating mb-3">
                            <input id="password" type="password" class="form-control form-control_gray @error('password') is-invalid @enderror"
                                   name="password" required autocomplete="new-password" placeholder="New Password *">
                            <label for="password">New Password *</label>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="pb-3"></div>

                        <!-- Konfirmasi Password -->
                        <div class="form-floating mb-3">
                            <input id="password-confirm" type="password" class="form-control form-control_gray"
                                   name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password *">
                            <label for="password-confirm">Confirm Password *</label>
                        </div>

                        <button class="btn btn-primary w-100 text-uppercase" type="submit">RESET PASSWORD</button>

                        <div class="customer-option mt-4 text-center">
                            <span class="text-secondary">Remember your password?</span>
                            <a href="{{ route('login') }}" class="btn-text">Back to Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
