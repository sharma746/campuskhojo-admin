<x-guest-layout title="Reset Password | CampusKhojo">
    <div class="container auth-shell">
        <div class="row g-4 align-items-stretch auth-grid">
            <div class="col-lg-5">
                <div class="auth-panel h-100 p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div class="auth-panel-content">
                        <div class="auth-kicker mb-4">Reset Password</div>
                        <h2 class="display-5 auth-side-title mb-3">Choose a stronger password.</h2>
                        <p class="auth-side-copy mb-5">
                            Set a new password for your CampusKhojo account and return to the dashboard with confidence and security.
                        </p>

                        <div class="auth-feature-list">
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">P</div>
                                <div>
                                    <div class="auth-feature-title">Protected account access</div>
                                    <p class="auth-feature-text">A fresh password helps keep your listings, leads, and reviews safer.</p>
                                </div>
                            </div>
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">R</div>
                                <div>
                                    <div class="auth-feature-title">Return quickly</div>
                                    <p class="auth-feature-text">Reset your password and continue your work from the admin panel without friction.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="small text-white-50 mt-4">Use a strong password with letters, numbers, and symbols.</div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card auth-card auth-form-card h-100 border-0">
                    <div class="auth-form-wrap d-flex flex-column justify-content-center h-100">
                        @include('auth.partials.brand-header', [
                            'title' => 'Set a new password',
                            'subtitle' => 'Choose a secure password to protect your CampusKhojo account.',
                        ])

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <div class="fw-semibold mb-2">{{ __('Whoops! Something went wrong.') }}</div>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf

                            <input type="hidden" name="token" value="{{ $request->route('token') }}">

                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email', $request->email) }}"
                                        class="form-control"
                                        placeholder="Enter your email address"
                                        required
                                        autofocus
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="form-label">{{ __('New Password') }}</label>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Enter a new password"
                                        required
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                                    <input
                                        id="password_confirmation"
                                        type="password"
                                        name="password_confirmation"
                                        class="form-control"
                                        placeholder="Confirm the new password"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="d-grid gap-3 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    {{ __('Reset Password') }}
                                </button>

                                <a href="{{ route('login') }}" class="btn btn-soft btn-lg">
                                    Back to login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
