@extends('layouts.app')

@section('title', 'Register | Secure Smart Task Manager')

@section('content')
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-7">
            <section class="surface-card h-100 p-4 p-lg-5">
                <span class="badge rounded-pill text-bg-success mb-3 px-3 py-2">
                    <i class="bi bi-shield-check me-1"></i>Secure Onboarding
                </span>
                <h1 class="display-6 fw-bold mb-3">Create your real workspace account</h1>
                <p class="text-secondary mb-4">
                    Use your own name, email, and password. Your tasks are isolated per account and protected by
                    session-based authentication middleware.
                </p>

                <div class="subtle-panel p-3">
                    <h2 class="h6 text-uppercase text-secondary fw-bold mb-2">Already Registered?</h2>
                    <p class="mb-3">Sign in with your account credentials to continue.</p>
                    <a href="{{ route('auth.login') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Go to Login
                    </a>
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="surface-card h-100 p-4 p-lg-5">
                <h2 class="h4 fw-bold mb-4">Create Account</h2>

                <form action="{{ route('auth.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            maxlength="60"
                            class="form-control form-control-lg @error('name') is-invalid @enderror"
                            required
                            autofocus
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            maxlength="255"
                            class="form-control form-control-lg @error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            minlength="8"
                            maxlength="64"
                            class="form-control form-control-lg @error('password') is-invalid @enderror"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            minlength="8"
                            maxlength="64"
                            class="form-control form-control-lg"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-person-check me-1"></i>Create Secure Account
                    </button>
                </form>
            </section>
        </div>
    </div>
@endsection
