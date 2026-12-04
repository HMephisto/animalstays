@extends('layouts.app')

@section('title', 'Log in | AnimalStays')
@section('description', 'Log in to your AnimalStays account.')

@section('content')
    <main id="main-content" class="as-public-page container py-4 py-lg-5">
        <div class="row">
            <div class="col-md-8 col-lg-6">
                <p class="as-label-sm mb-2">
                    Welcome to AnimalStays
                </p>

                <h1 class="h1 font-display mb-3">
                    A familiar place to return.
                </h1>

                <p class="text-body-secondary mb-4">
                    Log in to manage your pets and bookings.
                </p>

                <form
                    class="card border-0 rounded-4 bg-white p-4 p-lg-5 d-flex flex-column gap-3"
                    data-auth-form
                    method="POST"
                    action="{{ route('login.store') }}"
                    aria-label="Log in"
                    novalidate
                >
                    @csrf

                    @if(session('status'))
                        <div class="alert alert-success mb-0" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div>
                        <label for="email" class="form-label as-label-sm">
                            Email address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ is_string(old('email')) ? old('email') : '' }}"
                            class="form-control @error('email') is-invalid @enderror"
                            autocomplete="username"
                            inputmode="email"
                            maxlength="255"
                            required
                            autofocus
                            @error('email')
                                aria-invalid="true"
                                aria-describedby="email-error"
                            @enderror
                        >

                        @error('email')
                            <div id="email-error" class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label as-label-sm">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="current-password"
                            required
                            @error('password')
                                aria-invalid="true"
                                aria-describedby="password-error"
                            @enderror
                        >

                        @error('password')
                            <div id="password-error" class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div>
                        <div class="form-check">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="1"
                                class="form-check-input @error('remember') is-invalid @enderror"
                                @checked(old('remember') === '1')
                                @error('remember')
                                    aria-invalid="true"
                                    aria-describedby="remember-error"
                                @enderror
                            >

                            <label for="remember" class="form-check-label as-body-sm">
                                Remember me
                            </label>
                        </div>

                        @error('remember')
                            <div
                                id="remember-error"
                                class="invalid-feedback d-block"
                                role="alert"
                            >
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Log in
                    </button>

                    @if(Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="btn btn-secondary w-100"
                        >
                            New here? Create an account
                        </a>
                    @else
                        <p class="as-body-sm text-center mb-0">
                            Account registration is coming soon.
                        </p>
                    @endif
                </form>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.querySelector('[data-auth-form]')?.addEventListener('submit', function () {
            const button = this.querySelector('button[type="submit"]');

            if (button) {
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.textContent = 'Logging in…';
            }
        });
    </script>
@endpush