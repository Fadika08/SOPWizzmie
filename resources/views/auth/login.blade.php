@if ($crewApp ?? false)
    <x-guest-layout>
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route($crewApp ?? false ? 'crew.app.login' : 'login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                    required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox"
                        class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                        name="remember">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="ms-3">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </x-guest-layout>
@else
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#40194f">
        <title>Masuk Admin | SOP Wizzmie</title>
        <style>
            :root {
                color-scheme: light;
                font-family: "Segoe UI", system-ui, sans-serif;
                background: #f4eff6;
                color: #281c30;
                --muted: #675b6e;
                --brand: #762b80;
                --border: #d9cedd;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                min-height: 100svh;
                display: grid;
                place-items: center;
                padding: 24px;
                background: radial-gradient(ellipse at 10% 0%, #ead9f1, transparent 48%), #f4eff6;
            }

            button,
            input {
                font: inherit;
            }

            a {
                color: var(--brand);
                text-underline-offset: 4px;
            }

            :focus-visible {
                outline: 2px solid var(--brand);
                outline-offset: 3px;
            }

            .login {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1.12fr);
                width: min(980px, 100%);
                min-height: 560px;
                overflow: hidden;
                border: 1px solid #e4dae8;
                border-radius: 28px;
                background: #fff;
                box-shadow: 0 24px 75px #40214f1a;
            }

            .intro {
                position: relative;
                isolation: isolate;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                gap: 52px;
                overflow: hidden;
                padding: clamp(32px, 5vw, 58px);
                color: #fff;
                background: linear-gradient(155deg, #3c194d 8%, #602568 62%, #8e3984);
            }

            .intro::before,
            .intro::after {
                position: absolute;
                z-index: -1;
                content: "";
                width: 28rem;
                aspect-ratio: 1;
                border-radius: 50%;
                border: 1px solid #ffffff2b;
                right: -15rem;
                bottom: -14rem;
            }

            .intro::after {
                width: 35rem;
                right: -19rem;
                bottom: -18rem;
                box-shadow: 0 0 0 52px #ffffff0a, 0 0 0 105px #ffffff08;
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                font-weight: 700;
                letter-spacing: .025em;
            }

            .brand-mark {
                display: grid;
                place-items: center;
                width: 42px;
                height: 42px;
                border-radius: 13px;
                color: #55205f;
                background: #f5e2f6;
                font-size: 1.15rem;
                font-weight: 800;
            }

            .intro-copy {
                margin: auto 0;
            }

            .intro-title {
                margin: 0;
                max-width: 11ch;
                font-size: clamp(2.25rem, 4.5vw, 3.55rem);
                font-weight: 750;
                letter-spacing: -.055em;
                line-height: 1.06;
            }

            .intro-description {
                margin: 20px 0 0;
                max-width: 31ch;
                color: #f1dcf3;
                font-size: 1rem;
                line-height: 1.65;
            }

            .panel {
                display: grid;
                align-items: center;
                padding: clamp(30px, 6vw, 70px);
            }

            .form-wrap {
                width: min(100%, 390px);
                margin-inline: auto;
            }

            h1 {
                margin: 0;
                font-size: clamp(1.85rem, 4vw, 2.45rem);
                letter-spacing: -.045em;
                line-height: 1.12;
            }

            .form-description {
                margin: 12px 0 28px;
                color: var(--muted);
                line-height: 1.55;
            }

            .field {
                margin-bottom: 18px;
            }

            .field-label {
                display: block;
                margin-bottom: 7px;
                font-size: .9rem;
                font-weight: 650;
            }

            .input {
                width: 100%;
                min-height: 50px;
                padding: 12px 14px;
                border: 1px solid var(--border);
                border-radius: 11px;
                color: inherit;
                background: #fcfafd;
            }

            .input:hover {
                border-color: #b39bbd;
            }

            .input:focus {
                border-color: var(--brand);
                outline: 3px solid #ead8ef;
                outline-offset: 0;
            }

            .input[aria-invalid="true"] {
                border-color: #b32850;
            }

            .password-control {
                position: relative;
            }

            .password-control:has(.password-toggle:not([hidden])) .input {
                padding-inline-end: 6.65rem;
            }

            .password-toggle {
                position: absolute;
                inset-block: 4px;
                inset-inline-end: 4px;
                padding: 0 9px;
                border: 0;
                border-radius: 8px;
                color: var(--brand);
                background: transparent;
                cursor: pointer;
                font-size: .82rem;
                font-weight: 650;
            }

            .password-toggle:hover {
                background: #f3e7f5;
            }

            .options {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px 14px;
                margin: 4px 0 22px;
                font-size: .875rem;
            }

            .remember {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: var(--muted);
                cursor: pointer;
            }

            .remember input {
                width: 17px;
                height: 17px;
                margin: 0;
                accent-color: var(--brand);
            }

            .options a {
                font-weight: 650;
            }

            .submit {
                width: 100%;
                min-height: 51px;
                padding: 12px 16px;
                border: 1px solid transparent;
                border-radius: 11px;
                color: #fff;
                background: var(--brand);
                cursor: pointer;
                font-weight: 700;
            }

            .submit:hover {
                background: #63216e;
            }

            .field-error {
                margin: 7px 0 0;
                color: #a21e49;
                font-size: .875rem;
                line-height: 1.45;
            }

            .session-status {
                margin: 0 0 18px;
                padding: 11px 13px;
                border: 1px solid #bee4d3;
                border-radius: 10px;
                color: #155d43;
                background: #eefaf4;
                font-size: .875rem;
            }

            @media (max-width: 720px) {
                .login {
                    width: min(480px, 100%);
                    min-height: 0;
                    grid-template-columns: minmax(0, 1fr);
                }

                .intro {
                    padding: 24px 28px;
                }

                .intro-copy {
                    display: none;
                }

                .panel {
                    padding: 32px 28px;
                }
            }

            @media (max-width: 380px) {
                body {
                    padding: 12px;
                }

                .login {
                    border-radius: 20px;
                }

                .intro,
                .panel {
                    padding-inline: 19px;
                }
            }
        </style>
    </head>

    <body>
        <main class="login" aria-labelledby="login-title">
            <aside class="intro" aria-label="SOP Wizzmie">
                <div class="brand">
                    <span class="brand-mark" aria-hidden="true">W</span>
                    SOP Wizzmie
                </div>
                <div class="intro-copy">
                    <p class="intro-title">Kelola pelatihan Crew.</p>
                    <p class="intro-description">Atur materi SOP dan pantau progres pelatihan dari dashboard admin.</p>
                </div>
            </aside>

            <section class="panel">
                <div class="form-wrap">
                    <h1 id="login-title">Masuk Admin</h1>
                    <p class="form-description">Gunakan akun admin Wizzmie untuk melanjutkan.</p>

                    @if (session('status'))
                        <p class="session-status" role="status">{{ session('status') }}</p>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="field">
                            <label for="email" class="field-label">Email</label>
                            <input id="email" class="input" type="email" name="email"
                                value="{{ old('email') }}" required autofocus autocomplete="username"
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            @error('email')
                                <p id="email-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="password" class="field-label">Kata sandi</label>
                            <div class="password-control">
                                <input id="password" class="input" type="password" name="password" required
                                    autocomplete="current-password"
                                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                                <button id="password-toggle" class="password-toggle" type="button"
                                    aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false"
                                    hidden>Lihat</button>
                            </div>
                            @error('password')
                                <p id="password-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="options">
                            <label class="remember" for="remember_me">
                                <input id="remember_me" type="checkbox" name="remember" @checked(old('remember'))>
                                Ingat saya
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                            @endif
                        </div>

                        <button class="submit" type="submit">Masuk ke dashboard</button>
                    </form>
                </div>
            </section>
        </main>

        <script>
            const password = document.getElementById('password');
            const passwordToggle = document.getElementById('password-toggle');

            passwordToggle.hidden = false;
            passwordToggle.addEventListener('click', () => {
                const showPassword = password.type === 'password';
                password.type = showPassword ? 'text' : 'password';
                passwordToggle.setAttribute('aria-pressed', String(showPassword));
                passwordToggle.textContent = showPassword ? 'Sembunyikan' : 'Lihat';
            });
        </script>
    </body>

    </html>
@endif
