<section class="relative overflow-hidden bg-frost">
    <div class="pointer-events-none absolute inset-0 bg-grid-light opacity-70 [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-white blur-3xl"></div>

    <div class="shell relative py-16 sm:py-20">
        <div class="grid gap-8 lg:grid-cols-[1fr_auto] lg:items-center">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Start a project
                </p>
                <h2 class="display-title mt-4 max-w-2xl text-balance" data-reveal style="--reveal-delay: 60ms">
                    Tell us what you’re building.
                </h2>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-steel" data-reveal style="--reveal-delay: 120ms">
                    Share the site, product and timeline. We’ll come back with next steps, not a sales pitch.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row lg:flex-col" data-reveal style="--reveal-delay: 180ms">
                <a href="{{ route('contact') }}" class="btn btn-primary">
                    Request a quote
                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
                <a href="tel:{{ $site['primary_phone'] }}" class="btn btn-dark">
                    <x-icon name="phone" class="h-4 w-4" />
                    {{ $site['primary_phone_display'] }}
                </a>
            </div>
        </div>
    </div>
</section>
