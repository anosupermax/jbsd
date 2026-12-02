<section aria-label="Our capabilities" class="relative border-b border-white/10 bg-ink-2 text-white">
    <div class="marquee relative flex select-none overflow-hidden py-4 [mask-image:linear-gradient(to_right,transparent,black_7%,black_93%,transparent)]">
        <div class="animate-marquee flex w-max">
            @for ($copy = 0; $copy < 2; $copy++)
                <div class="flex shrink-0 items-center" @if ($copy === 1) aria-hidden="true" @endif>
                    @foreach ($site['ticker'] as $item)
                        <span class="flex items-center gap-8 px-8 text-[10px] font-medium uppercase tracking-[0.24em] text-white/45 sm:text-[11px]">
                            {{ $item }}
                            <span class="h-1.5 w-1.5 rotate-45 bg-ice/70"></span>
                        </span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
</section>
