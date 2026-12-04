@extends('layouts.app')

@section('title', 'Create an account | AnimalStays')
@section('description', 'Create your AnimalStays customer account.')

@section('content')
    <main id="main-content" class="as-public-page container py-4 py-lg-5">
        <div class="row">
            <div class="col-md-8 col-lg-6">
                <p class="as-label-sm mb-2">
                    Welcome to AnimalStays
                </p>

                <h1 class="h1 font-display mb-3">
                    Their next stay starts here.
                </h1>

                <p class="text-body-secondary mb-4">
                    Create an account to save your cat’s profile and manage their stays.
                </p>

                <form class="card border-0 rounded-4 bg-white p-4 p-lg-5 d-flex flex-column gap-3"
                    data-auth-form method="POST" action="{{ route('register.store') }}"
                    aria-label="Create an account" novalidate>
                    @csrf

                    @error('role')
                        <div class="alert alert-danger mb-0" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                    <div>
                        <label for="name" class="form-label as-label-sm">
                            Full name
                        </label>

                        <input type="text" id="name" name="name" value="{{ is_string(old('name')) ? old('name') : '' }}"
                            class="form-control @error('name') is-invalid @enderror" autocomplete="name" maxlength="255"
                            required autofocus @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>

                        @error('name')
                            <div id="name-error" class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="form-label as-label-sm">
                            Email address
                        </label>

                        <input type="email" id="email" name="email"
                            value="{{ is_string(old('email')) ? old('email') : '' }}"
                            class="form-control @error('email') is-invalid @enderror" autocomplete="username"
                            inputmode="email" maxlength="255" required @error('email') aria-invalid="true"
                            aria-describedby="email-error" @enderror>

                        @error('email')
                            <div id="email-error" class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div>
                        <label for="no_hp" class="form-label as-label-sm">
                            Phone number (optional)
                        </label>

                        <input type="tel" id="no_hp" name="no_hp" value="{{ is_string(old('no_hp')) ? old('no_hp') : '' }}"
                            class="form-control @error('no_hp') is-invalid @enderror" autocomplete="tel" inputmode="tel"
                            maxlength="20" aria-describedby="phone-help{{ $errors->has('no_hp') ? ' phone-error' : '' }}"
                            @error('no_hp') aria-invalid="true" @enderror>

                        <div id="phone-help" class="form-text">
                            For example: 081234567890 or +62 812-3456-7890.
                        </div>

                        @error('no_hp')
                            <div id="phone-error" class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label as-label-sm">
                            Password
                        </label>

                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" autocomplete="new-password"
                            minlength="8"
                            aria-describedby="password-help{{ $errors->has('password') ? ' password-error' : '' }}" required
                            @error('password') aria-invalid="true" @enderror>

                        <div id="password-help" class="form-text">
                            At least 8 characters.
                        </div>

                        @error('password')
                            <div id="password-error" class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label as-label-sm">
                            Confirm password
                        </label>

                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            autocomplete="new-password" required @error('password_confirmation') aria-invalid="true"
                            aria-describedby="password-confirmation-error" @enderror>

                        @error('password_confirmation')
                            <div id="password-confirmation-error" class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Create account
                    </button>

                    <a href="{{ route('login') }}" class="btn btn-secondary w-100">
                        Already have an account? Log in
                    </a>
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
                button.textContent = 'Creating account…';
            }
        });
    </script>
@endpush