<x-guest-layout title="Login | CampusKhojo">
    <div class="container auth-shell">
        <div class="row g-4 align-items-stretch auth-grid">
            <div class="col-lg-5">
                <div class="auth-panel h-100 p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div class="auth-panel-content">
                        <div class="auth-kicker mb-4">Student Access</div>
                        <h2 class="display-5 auth-side-title mb-3">Welcome back to CampusKhojo.</h2>
                        <p class="auth-side-copy mb-5">
                            Sign in to manage leads, explore listings, and stay on top of your academic discovery workflow with one professional dashboard.
                        </p>

                        <div class="auth-feature-list">
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">1</div>
                                <div>
                                    <div class="auth-feature-title">Centralised access</div>
                                    <p class="auth-feature-text">Open coaching, college, school, lead, and review modules from one secure workspace.</p>
                                </div>
                            </div>
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">2</div>
                                <div>
                                    <div class="auth-feature-title">Trusted branding</div>
                                    <p class="auth-feature-text">A cleaner experience that feels more like a real product and less like a starter template.</p>
                                </div>
                            </div>
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">3</div>
                                <div>
                                    <div class="auth-feature-title">Ready to scale</div>
                                    <p class="auth-feature-text">Built for public listings, reviews, and a future student-facing frontend.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="small text-white-50 mt-4">CampusKhojo Admin and Listing Platform</div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card auth-card auth-form-card h-100 border-0">
                    <div class="auth-form-wrap d-flex flex-column justify-content-center h-100">
                        @include('auth.partials.brand-header', [
                            'title' => 'Sign in to your account',
                            'subtitle' => 'Access your dashboard and continue managing listings, leads, and student feedback.',
                        ])

                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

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

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control"
                                    placeholder="Enter your email address"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('Password') }}</label>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password"
                                >
                            </div>

                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                                <div class="form-check">
                                    <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                                    <label for="remember_me" class="form-check-label">{{ __('Keep me signed in') }}</label>
                                </div>

                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="link-primary text-decoration-none fw-semibold">
                                        {{ __('Forgot password?') }}
                                    </a>
                                @endif
                            </div>

                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    {{ __('Log in') }}
                                </button>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-soft btn-lg">
                                        Create a new account
                                    </a>
                                @endif
                            </div>

                            <div class="auth-footer-note mt-4">
                                Secure login for the CampusKhojo admin experience.
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
