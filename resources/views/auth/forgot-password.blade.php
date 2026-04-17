<x-guest-layout title="Forgot Password | CampusKhojo">
    <div class="container auth-shell">
        <div class="row g-4 align-items-stretch auth-grid">
            <div class="col-lg-5">
                <div class="auth-panel h-100 p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div class="auth-panel-content">
                        <div class="auth-kicker mb-4">Account Recovery</div>
                        <h2 class="display-5 auth-side-title mb-3">Recover access without stress.</h2>
                        <p class="auth-side-copy mb-5">
                            We will send a secure reset link to your registered email so you can quickly get back into your CampusKhojo account.
                        </p>

                        <div class="auth-feature-list">
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">S</div>
                                <div>
                                    <div class="auth-feature-title">Secure reset flow</div>
                                    <p class="auth-feature-text">A protected recovery process that helps keep your account safe and verified.</p>
                                </div>
                            </div>
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">F</div>
                                <div>
                                    <div class="auth-feature-title">Fast access</div>
                                    <p class="auth-feature-text">Get back to your dashboard and continue working on listings without delay.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="small text-white-50 mt-4">Password reset support for your admin account.</div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card auth-card auth-form-card h-100 border-0">
                    <div class="auth-form-wrap d-flex flex-column justify-content-center h-100">
                        @include('auth.partials.brand-header', [
                            'title' => 'Forgot your password?',
                            'subtitle' => 'Enter your email address and we will send you a password reset link.',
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

                        <div class="alert alert-light border mb-4" role="alert">
                            {{ __('Use your registered email address to receive a secure password reset link.') }}
                        </div>

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf

                            <div class="mb-4">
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

                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    {{ __('Send Reset Link') }}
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
