<x-guest-layout title="Register | CampusKhojo">
    <div class="container auth-shell">
        <div class="row g-4 align-items-stretch auth-grid">
            <div class="col-lg-5">
                <div class="auth-panel h-100 p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div class="auth-panel-content">
                        <div class="auth-kicker mb-4">New Account</div>
                        <h2 class="display-5 auth-side-title mb-3">Create a clean start with CampusKhojo.</h2>
                        <p class="auth-side-copy mb-5">
                            Register your account to manage listings professionally and keep your academic directory ready for students and parents.
                        </p>

                        <div class="auth-feature-list">
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">A</div>
                                <div>
                                    <div class="auth-feature-title">Structured admin flow</div>
                                    <p class="auth-feature-text">Add coaching, colleges, schools, leads, and reviews in one connected workspace.</p>
                                </div>
                            </div>
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">B</div>
                                <div>
                                    <div class="auth-feature-title">Better presentation</div>
                                    <p class="auth-feature-text">Use a branded and reliable admin panel that feels polished from the first screen.</p>
                                </div>
                            </div>
                            <div class="auth-feature-item">
                                <div class="auth-feature-icon">C</div>
                                <div>
                                    <div class="auth-feature-title">Future-ready setup</div>
                                    <p class="auth-feature-text">A strong base for launching your frontend listings and student review experience.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="small text-white-50 mt-4">Create your admin identity and continue building.</div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card auth-card auth-form-card h-100 border-0">
                    <div class="auth-form-wrap d-flex flex-column justify-content-center h-100">
                        @include('auth.partials.brand-header', [
                            'title' => 'Create your account',
                            'subtitle' => 'Set up your CampusKhojo account to access the admin dashboard and content modules.',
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

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="name" class="form-label">{{ __('Full Name') }}</label>
                                    <input
                                        id="name"
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        class="form-control"
                                        placeholder="Enter your full name"
                                        required
                                        autofocus
                                    >
                                </div>

                                <div class="col-12">
                                    <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="form-control"
                                        placeholder="Enter your email address"
                                        required
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="form-label">{{ __('Password') }}</label>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Create a password"
                                        required
                                        autocomplete="new-password"
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                                    <input
                                        id="password_confirmation"
                                        type="password"
                                        name="password_confirmation"
                                        class="form-control"
                                        placeholder="Confirm your password"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="d-grid gap-3 mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    {{ __('Register') }}
                                </button>

                                <a href="{{ route('login') }}" class="btn btn-soft btn-lg">
                                    {{ __('Already registered? Log in') }}
                                </a>
                            </div>

                            <div class="auth-footer-note mt-4">
                                Your account helps you manage listings with a more professional workflow.
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
