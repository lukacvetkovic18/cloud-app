<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign In | CloudApp</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="login-page">

    <div class="login-wrapper">

        {{-- Branding panel --}}
        <aside class="login-brand-panel">

            <div class="login-brand">
                <i class="bi bi-cloud-fill"></i>
                <span>CloudApp</span>
            </div>

            <div class="login-brand-content">

                <div class="login-illustration">
                    <i class="bi bi-cloud-arrow-up"></i>
                </div>

                <h1>
                    Your files.<br>
                    Your workspace.
                </h1>

                <p>
                    Store, organize and access your files
                    in one convenient place.
                </p>

                <div class="login-features">

                    <div class="login-feature">
                        <i class="bi bi-shield-check"></i>
                        <span>Secure file management</span>
                    </div>

                    <div class="login-feature">
                        <i class="bi bi-folder2-open"></i>
                        <span>Organized cloud storage</span>
                    </div>

                    <div class="login-feature">
                        <i class="bi bi-people"></i>
                        <span>Role-based access control</span>
                    </div>

                </div>

            </div>

            <div class="login-footer">
                &copy; {{ date('Y') }} CloudApp
            </div>

        </aside>

        {{-- Login form panel --}}
        <main class="login-form-panel">

            <div class="login-form-container">

                {{-- Mobile branding --}}
                <div class="login-mobile-brand">
                    <i class="bi bi-cloud-fill"></i>
                    <span>CloudApp</span>
                </div>

                <div class="mb-4">

                    <h2 class="login-title">
                        Welcome back
                    </h2>

                    <p class="login-subtitle">
                        Sign in to your CloudApp account.
                    </p>

                </div>

                {{-- Validation errors --}}
                @include('partials.alerts')

                <form method="POST"
                      action="{{ route('login.submit') }}">

                    @csrf

                    {{-- Username --}}
                    <div class="mb-3">

                        <label for="username" class="form-label">
                            Username
                        </label>

                        <div class="login-input-wrapper">

                            <i class="bi bi-person login-input-icon"></i>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username') }}"
                                placeholder="Enter your username"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                    </div>

                    {{-- Password --}}
                    <div class="mb-4">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="login-input-wrapper">

                            <i class="bi bi-lock login-input-icon"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control login-password-input"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="passwordToggle"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="bi bi-eye"
                                   id="passwordToggleIcon"></i>
                            </button>

                        </div>

                    </div>

                    {{-- Submit button --}}
                    <button
                        type="submit"
                        class="btn btn-primary login-submit-button"
                    >

                        Sign In
                        <i class="bi bi-arrow-right ms-2"></i>

                    </button>

                </form>

                <div class="login-security-note">

                    <i class="bi bi-shield-check"></i>

                    <span>Authorized users only</span>

                </div>

            </div>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordToggleIcon = document.getElementById('passwordToggleIcon');

        passwordToggle.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            passwordToggleIcon.className = isHidden
                ? 'bi bi-eye-slash'
                : 'bi bi-eye';

            passwordToggle.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );

            passwordToggle.setAttribute(
                'aria-pressed',
                String(isHidden)
            );
        });
    </script>

</body>
</html>