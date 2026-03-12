@extends('layouts.app')

@section('title', 'Login | Secure Smart Task Manager')

@section('content')
    <div class="row g-4 align-items-stretch">
        <div class="col-lg-7">
            <section class="surface-card h-100 p-4 p-lg-5">
                <span class="badge rounded-pill text-bg-primary mb-3 px-3 py-2">
                    <i class="bi bi-stars me-1"></i>Professional Workflow
                </span>
                <h1 class="display-6 fw-bold mb-3">Enterprise-grade personal task control</h1>
                <p class="text-secondary mb-4">
                    Track priorities, deadlines, and completion trends with secure session-based authentication
                    and robust server-side validation.
                </p>

                <div class="subtle-panel p-3">
                    <h2 class="h6 text-uppercase text-secondary fw-bold mb-2">New User</h2>
                    <p class="mb-3">Create your real account with your own email and secure password.</p>
                    <a href="{{ route('auth.register') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i>Create Account
                    </a>
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="surface-card h-100 p-4 p-lg-5">
                <h2 class="h4 fw-bold mb-4">Sign In</h2>

                <form action="{{ route('auth.attempt') }}" method="POST" novalidate>
                    @csrf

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
                            autofocus
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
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

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Secure Login
                    </button>
                </form>

                <p class="text-secondary small mb-0 mt-3 text-center">
                    No account yet?
                    <a href="{{ route('auth.register') }}" class="fw-semibold">Register now</a>
                </p>
            </section>
        </div>
    </div>
@endsection
