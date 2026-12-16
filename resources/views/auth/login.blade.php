<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings[6]->value ?? 'SANJU TECHNICS' }} | Login</title>
    <link rel="icon" href="{{ asset($settings[13]->value ?? 'Company Logo/sanju_technics_logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('styles/sanju-theme.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="min-h-dvh text-slate-100 flex flex-col justify-between relative overflow-hidden">
    <div class="flex-grow flex items-center justify-center p-4">
        <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-2 st-glass rounded-3xl overflow-hidden relative z-10">
            <!-- Brand Showcase Side -->
            <div class="bg-gradient-to-br from-[#131d2f]/75 via-[#0f1928]/70 to-[#0d223d]/75 p-8 lg:p-10 flex flex-col items-center justify-center text-center border-b lg:border-b-0 lg:border-r border-white/10">
                <div class="relative mb-6">
                    <div class="absolute inset-0 rounded-full bg-sky-500/30 blur-2xl"></div>
                    <img src="{{ asset($settings[1]->value ?? 'Company Logo/sanju_technics_logo.jpg') }}"
                         alt="Sanju Technics Logo"
                         class="relative w-44 h-44 lg:w-52 lg:h-52 rounded-full object-cover ring-2 ring-sky-400/75 shadow-2xl shadow-sky-500/25">
                </div>
                <h2 class="text-2xl font-extrabold tracking-wide text-white">
                    <span class="text-sky-400">SANJU</span> TECHNICS
                </h2>
                <p class="text-sm text-slate-400 mt-1">Your every mobile..</p>
                <div class="mt-6 inline-flex items-center gap-2 px-4 py-1.5 rounded-full st-glass-pill text-sky-300 text-xs font-medium">
                    <i class="bi bi-phone-fill"></i>
                    Mobile Repair &amp; POS System
                </div>
            </div>

            <!-- Login Form Side -->
            <div class="bg-[#182234]/65 backdrop-blur-2xl p-8 lg:p-10 flex flex-col justify-center">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-white">Welcome Back</h1>
                    <p class="text-sm text-slate-400 mt-1">Sign in to access your repair &amp; sales workspace.</p>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 mb-5 text-sm text-rose-300 bg-rose-500/15 border border-rose-500/35 rounded-xl backdrop-blur-md">
                        <ul class="pl-4 list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" id="email" required placeholder="admin@sanjutechnics.lk"
                                value="{{ old('email') }}"
                                class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input required autocomplete="current-password" type="password" name="password" id="password"
                                placeholder="Enter your password"
                                class="w-full pl-10 pr-10 py-2.5 text-sm rounded-xl">
                            <button type="button" id="togglePassword"
                                class="st-raw-btn absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-sky-400 transition-colors">
                                <i id="eyeIcon" class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2.5 text-sm text-slate-300 select-none cursor-pointer" for="remember">
                            <input type="checkbox" name="remember" id="remember"
                                class="w-4 h-4 rounded bg-white/5 border-white/20 text-sky-500 focus:ring-sky-500/30"
                                {{ old('remember') ? 'checked' : '' }}>
                            Remember Me
                        </label>
                    </div>

                    <button type="submit" id="loginButton"
                        class="w-full py-3 rounded-xl bg-sky-500 text-white font-semibold text-sm flex items-center justify-center gap-2">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Sign In</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    @include('layouts.footer')

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });

        document.querySelector('form').addEventListener('submit', function () {
            const loginButton = document.getElementById('loginButton');
            loginButton.disabled = true;
            loginButton.innerHTML = '<i class="bi bi-hourglass-split"></i><span>Signing in...</span>';
            loginButton.classList.add('opacity-70', 'cursor-not-allowed');
        });
    </script>
</body>

</html>
