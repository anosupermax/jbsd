<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — JBSD Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-ink antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col overflow-y-auto bg-ink px-4 py-5 text-white lg:flex">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl px-2 py-1">
                <img src="{{ asset('media/images/jbsd-international-logo.png') }}" alt="JBSD International" width="400" height="267" class="brand-logo-on-dark h-9 w-auto">

                <span class="block text-[9px] font-semibold uppercase tracking-[0.28em] text-white/40">Admin studio</span>
            </a>

            <nav class="mt-8 flex-1 space-y-6 text-sm" aria-label="Admin">
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" @class(['flex items-center gap-3 rounded-xl px-3 py-2.5 transition', 'bg-white/10 text-white' => request()->routeIs('admin.dashboard'), 'text-white/55 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.dashboard')])>
                        <x-icon name="bolt" class="h-4 w-4" />
                        Dashboard
                    </a>
                    <a href="{{ route('admin.resources.index', 'books') }}" @class(['flex items-center gap-3 rounded-xl px-3 py-2.5 transition', 'bg-white/10 text-white' => request()->routeIs('admin.resources.*') && request()->route('resource') === 'books', 'text-white/55 hover:bg-white/5 hover:text-white' => ! (request()->routeIs('admin.resources.*') && request()->route('resource') === 'books')])>
                        <x-icon name="bricks" class="h-4 w-4" />
                        Books
                    </a>
                    <a href="{{ route('admin.albums.index') }}" @class(['flex items-center gap-3 rounded-xl px-3 py-2.5 transition', 'bg-white/10 text-white' => request()->routeIs('admin.albums.*', 'admin.videos.*'), 'text-white/55 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.albums.*', 'admin.videos.*')])>
                        <x-icon name="cube" class="h-4 w-4" />
                        Our Gallery
                    </a>
                    <a href="{{ route('admin.book-orders.index') }}" @class(['flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 transition', 'bg-white/10 text-white' => request()->routeIs('admin.book-orders.*'), 'text-white/55 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.book-orders.*')])>
                        <span class="flex items-center gap-3">
                            <x-icon name="mail" class="h-4 w-4" />
                            Book orders
                        </span>
                        @php($pendingOrders = \App\Models\BookOrder::pending()->count())
                        @if ($pendingOrders > 0)
                            <span class="rounded-full bg-ice px-2 py-0.5 text-[9px] font-bold text-ink">{{ $pendingOrders }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.book-payment.edit') }}" @class(['flex items-center gap-3 rounded-xl px-3 py-2.5 transition', 'bg-white/10 text-white' => request()->routeIs('admin.book-payment.*'), 'text-white/55 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.book-payment.*')])>
                        <x-icon name="wrench" class="h-4 w-4" />
                        Payment details
                    </a>
                </div>

            <div class="mt-8 border-t border-white/10 pt-4">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-white/55 transition hover:bg-white/5 hover:text-white">
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                    View website
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm text-white/55 transition hover:bg-white/5 hover:text-white">
                        <x-icon name="close" class="h-4 w-4" />
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1 lg:pl-64">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur-xl">
                <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-10">
                    <div class="flex min-w-0 items-center gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center lg:hidden">
                            <img src="{{ asset('media/images/jbsd-international-logo.png') }}" alt="JBSD International" width="400" height="267" class="h-7 w-auto">
                        </a>
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400">JBSD Admin</p>
                            <h1 class="truncate font-display text-lg font-semibold tracking-[-0.03em] text-ink">@yield('title', 'Dashboard')</h1>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <details class="relative lg:hidden">
                            <summary class="flex h-9 cursor-pointer list-none items-center gap-2 rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-600">
                                Menu
                                <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                            </summary>
                            <div class="absolute right-0 top-11 z-50 w-60 rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl">
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Dashboard</a>
                                <a href="{{ route('admin.resources.index', 'books') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Books</a>
                                <a href="{{ route('admin.albums.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Our Gallery</a>
                                <a href="{{ route('admin.book-orders.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Book orders</a>
                                <a href="{{ route('admin.book-payment.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">Payment details</a>
                                <div class="my-1 border-t border-slate-100"></div>
                                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">View website</a>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-slate-600 hover:bg-slate-50">Sign out</button>
                                </form>
                            </div>
                        </details>

                        <div class="hidden text-right sm:block">
                            <p class="text-xs font-semibold text-slate-600">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-slate-400">{{ auth()->user()->email }}</p>
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-frost font-display text-sm font-bold text-ice">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
                @include('admin.partials.flash')

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                        <p class="font-semibold">Please check the form and try again.</p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
