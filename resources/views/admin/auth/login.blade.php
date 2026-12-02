<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin sign in — JBSD International</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-white font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden overflow-hidden bg-ink p-10 text-white lg:flex lg:flex-col lg:justify-between xl:p-14">
            <div class="pointer-events-none absolute inset-0 bg-grid-dark opacity-40 [mask-image:radial-gradient(ellipse_at_center,black,transparent_82%)]"></div>
            <div class="pointer-events-none absolute inset-0 bg-noise opacity-[0.05]"></div>
            <div class="pointer-events-none absolute -left-32 bottom-10 h-96 w-96 rounded-full bg-ice/15 blur-[140px]"></div>

            <a href="{{ route('home') }}" class="relative flex items-center gap-4">
                <img src="{{ asset('media/images/jbsd-international-logo.png') }}" alt="JBSD International" width="400" height="267" class="brand-logo-on-dark h-14 w-auto">
                <span class="block text-[9px] font-semibold uppercase tracking-[0.28em] text-white/40">Admin studio</span>
            </a>

            <div class="relative max-w-lg">
                <p class="eyebrow text-ice-bright">
                    <span class="h-px w-8 bg-ice"></span>
                    Admin studio
                </p>
                <h1 class="mt-5 font-display text-4xl font-extrabold leading-[1.05] tracking-[-0.05em] text-balance xl:text-5xl">
                    Run the site.<br>
                    <span class="text-gradient-ice">Keep the cold chain moving.</span>
                </h1>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-white/50">
                    Publish services, manage projects and books, answer enquiries and update every line of copy from one place.
                </p>
            </div>

            <p class="relative text-[11px] text-white/30">JBSD International · Lagos, Abuja &amp; Ibadan</p>
        </section>

        <section class="flex items-center justify-center px-5 py-12 sm:px-10">
            <div class="w-full max-w-sm">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 transition hover:text-ink lg:hidden">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Back to website
                </a>

                <p class="mt-8 text-[10px] font-semibold uppercase tracking-[0.24em] text-slate-400 lg:mt-0">Welcome back</p>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-[-0.04em] text-ink">Sign in to admin</h2>
                <p class="mt-2 text-sm text-steel">Use an administrator account to continue.</p>

                @if ($errors->any())
                    <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="username" class="form-label">Username or email</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" @class(['form-input', 'form-field-error' => $errors->has('email')])>
                    </div>

                    <div>
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password" @class(['form-input', 'form-field-error' => $errors->has('password')])>
                    </div>

                    <label class="flex items-center gap-3 text-xs font-medium text-slate-500">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-ice focus:ring-ice/20">
                        Keep me signed in
                    </label>

                    <button type="submit" class="btn btn-dark w-full">
                        Sign in
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </button>
                </form>

                <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-2 text-xs font-semibold text-slate-400 transition hover:text-ink">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Back to website
                </a>
            </div>
        </section>
    </div>
</body>
</html>
