<footer class="relative overflow-hidden bg-ink text-white">
    <div class="pointer-events-none absolute inset-0 bg-noise opacity-[0.05]"></div>
    <div class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-ice/10 blur-[120px]"></div>
    <div class="pointer-events-none absolute -right-24 bottom-16 h-80 w-80 rounded-full bg-flame/10 blur-[120px]"></div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 flex justify-center overflow-hidden">
        <span class="translate-y-[36%] font-display text-[24vw] font-extrabold leading-none tracking-[-0.08em] text-white/[0.025]">JBSD</span>
    </div>

    <div class="shell relative">
        <div class="grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-[1.4fr_0.65fr_0.9fr_1fr] lg:gap-12 lg:py-20">
            <div class="sm:col-span-2 lg:col-span-1">
                <x-brand variant="dark" />
                <p class="mt-5 max-w-xs text-[0.84rem] leading-relaxed text-white/45">
                    Cold rooms, ice block machines, climate systems and building materials — engineered in Nigeria, delivered with care.
                </p>
                @if (! empty($site['socials']))
                    <div class="mt-5 flex items-center gap-2">
                        @foreach ($site['socials'] as $social)
                            <a
                                href="{{ $social['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Visit JBSD International on {{ $social['label'] }}"
                                title="{{ $social['label'] }}"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white/60 transition duration-300 hover:-translate-y-0.5 hover:border-ice-bright/50 hover:bg-ice hover:text-white"
                            >
                                <x-icon :name="$social['name']" class="h-4 w-4" />
                            </a>
                        @endforeach
                    </div>
                @endif
                <div class="mt-6 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/45">BN {{ $site['bn'] }}</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[9px] font-semibold uppercase tracking-[0.14em] text-white/45">CAC registered</span>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-white/35">Explore</p>
                <ul class="mt-4 space-y-2.5">
                    <li><a href="{{ route('home') }}" class="text-sm text-white/55 transition hover:text-ice-bright">Home</a></li>
                    @foreach ($site['nav'] as $link)
                        <li><a href="{{ $link['href'] }}" class="text-sm text-white/55 transition hover:text-ice-bright">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-white/35">Services</p>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($site['services'] as $service)
                        <li>
                            <a href="{{ route('services.show', $service['slug']) }}" class="text-sm text-white/55 transition hover:text-ice-bright">{{ $service['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-white/35">Visit us</p>
                <div class="mt-4 space-y-4">
                    @foreach ($site['offices'] as $office)
                        <div class="flex gap-3">
                            <x-icon name="pin" class="mt-0.5 h-4 w-4 shrink-0 text-ice" />
                            <div>
                                <p class="text-xs font-semibold text-white">{{ $office['city'] }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-white/45">{{ $office['address'] }}</p>
                                <a href="tel:{{ $office['phone'] }}" class="mt-1 inline-flex text-xs text-white/55 transition hover:text-ice-bright">{{ $office['phone_display'] }}</a>
                            </div>
                        </div>
                    @endforeach
                    <a href="mailto:{{ $site['primary_email'] }}" class="inline-flex items-center gap-2 text-xs text-white/55 transition hover:text-ice-bright">
                        <x-icon name="mail" class="h-4 w-4 text-ice" />
                        {{ $site['primary_email'] }}
                    </a>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-t border-white/10 py-6 text-[11px] text-white/30 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $site['legal_name'] }}. All rights reserved.</p>
            <p class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span>BN {{ $site['bn'] }} · CRBN {{ $site['crbn'] }}</span>
                <span class="hidden h-3 w-px bg-white/15 sm:block"></span>
                <span>{{ $site['tagline'] }}</span>
            </p>
        </div>
    </div>

    <a
        href="https://wa.me/{{ $site['whatsapp'] }}?text={{ rawurlencode($site['whatsapp_message']) }}"
        target="_blank"
        rel="noopener"
        aria-label="Chat with JBSD on WhatsApp"
        class="group fixed bottom-5 right-5 z-40 flex h-12 w-12 items-center justify-center rounded-full bg-[#1fa855] text-white shadow-[0_16px_40px_-12px_rgba(31,168,85,0.8)] ring-4 ring-white/10 transition duration-300 hover:scale-105 hover:bg-[#25c064] sm:bottom-6 sm:right-6"
    >
        <span class="absolute inset-0 -z-10 animate-ping rounded-full bg-[#1fa855]/30"></span>
        <x-icon name="whatsapp" class="h-6 w-6" />
        <span class="pointer-events-none absolute right-full mr-3 hidden whitespace-nowrap rounded-full bg-ink px-3 py-1.5 text-[11px] font-medium text-white opacity-0 shadow-xl transition duration-300 group-hover:opacity-100 lg:block">
            Chat on WhatsApp
        </span>
    </a>
</footer>
