<header id="site-header" data-header class="fixed inset-x-0 top-0 z-50">
    <div class="shell">
        <div data-header-inner class="mt-3 flex items-center justify-between gap-4 rounded-2xl border border-white/80 bg-frost/95 px-4 py-3 shadow-[0_18px_44px_-28px_rgba(0,32,96,0.45)] backdrop-blur-xl sm:mt-4 sm:px-5">
            <x-brand />

            <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Primary">
                @foreach ($site['nav'] as $link)
                    @php
                        $active = request()->routeIs($link['active']);
                    @endphp
                    <a href="{{ $link['href'] }}" data-nav-link @class(['nav-link', 'is-active' => $active]) @if ($active) aria-current="page" @endif>{{ $link['label'] }}</a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <a href="tel:{{ $site['primary_phone'] }}" class="hidden items-center gap-2 rounded-full px-3 py-2 text-[0.82rem] font-medium text-ink/65 transition hover:text-navy xl:inline-flex">
                    <x-icon name="phone" class="h-4 w-4 text-ice" />
                    {{ $site['primary_phone_display'] }}
                </a>
                <a href="{{ route('contact') }}" class="btn btn-primary !px-5 !py-2.5">
                    Get a quote
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
            </div>

            <button type="button" data-menu-toggle aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-ink/10 bg-ink/5 text-ink transition hover:bg-ink/10 lg:hidden">
                <span data-menu-icon-open><x-icon name="menu" class="h-5 w-5" /></span>
                <span data-menu-icon-close class="hidden"><x-icon name="close" class="h-5 w-5" /></span>
            </button>
        </div>

        <div id="mobile-menu" data-mobile-menu class="mt-2 hidden overflow-hidden rounded-2xl border border-ink/10 bg-white/95 shadow-[0_24px_60px_-30px_rgba(0,32,96,0.45)] backdrop-blur-xl lg:hidden">
            <nav class="grid gap-1 p-3" aria-label="Mobile">
                @foreach ($site['nav'] as $link)
                    <a href="{{ $link['href'] }}" data-mobile-link class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-medium text-ink/75 transition hover:bg-mist hover:text-ink">
                        {{ $link['label'] }}
                        <x-icon name="arrow-up-right" class="h-4 w-4 text-ink/35" />
                    </a>
                @endforeach
            </nav>
            <div class="grid gap-3 border-t border-ink/10 p-4">
                <a href="tel:{{ $site['primary_phone'] }}" class="inline-flex items-center gap-2 text-sm font-medium text-ink/70">
                    <x-icon name="phone" class="h-4 w-4 text-ice" />
                    {{ $site['primary_phone_display'] }}
                </a>
                <a href="{{ route('contact') }}" data-mobile-link class="btn btn-primary w-full">
                    Request a quote
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </div>
</header>
