@php $headingTag = $headingTag ?? 'h2'; @endphp

<section id="contact" class="relative section-space overflow-hidden bg-mist">
    <div class="pointer-events-none absolute inset-0 bg-grid-light opacity-70 [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]"></div>
    <div class="pointer-events-none absolute -right-32 top-10 h-[28rem] w-[28rem] rounded-full bg-frost blur-3xl"></div>
    <div class="pointer-events-none absolute -left-32 bottom-0 h-[24rem] w-[24rem] rounded-full bg-white blur-3xl"></div>

    <div class="shell relative">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
            <div>
                <p class="eyebrow text-ice" data-reveal>
                    <span class="h-px w-8 bg-ice"></span>
                    Start a project
                </p>
                <{{ $headingTag }} class="display-title mt-5 max-w-md text-balance" data-reveal style="--reveal-delay: 60ms">
                    Tell us what you’re building.
                </{{ $headingTag }}>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-steel" data-reveal style="--reveal-delay: 120ms">
                    A new cold room, an ice block line, air conditioning or building materials — share the details and we’ll come back with next steps, not a sales pitch.
                </p>

                <div class="mt-8 space-y-3" data-reveal style="--reveal-delay: 180ms">
                    <a href="tel:{{ $site['primary_phone'] }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-card transition duration-300 hover:-translate-y-0.5 hover:border-ice/40">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-frost text-ice transition group-hover:bg-ice group-hover:text-white">
                            <x-icon name="phone" class="h-5 w-5" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Call the team</span>
                            <span class="mt-0.5 block font-display text-base font-semibold text-ink">{{ $site['primary_phone_display'] }}</span>
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:text-ice" />
                    </a>

                    <a href="mailto:{{ $site['primary_email'] }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-card transition duration-300 hover:-translate-y-0.5 hover:border-ice/40">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-frost text-ice transition group-hover:bg-ice group-hover:text-white">
                            <x-icon name="mail" class="h-5 w-5" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Email</span>
                            <span class="mt-0.5 block truncate text-sm font-semibold text-ink">{{ $site['primary_email'] }}</span>
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:text-ice" />
                    </a>

                    <a href="https://wa.me/{{ $site['whatsapp'] }}?text={{ rawurlencode($site['whatsapp_message']) }}" target="_blank" rel="noopener" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-card transition duration-300 hover:-translate-y-0.5 hover:border-ice/40">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-frost text-ice transition group-hover:bg-ice group-hover:text-white">
                            <x-icon name="whatsapp" class="h-5 w-5" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">WhatsApp</span>
                            <span class="mt-0.5 block text-sm font-semibold text-ink">Chat with an engineer</span>
                        </span>
                        <x-icon name="arrow-up-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:text-ice" />
                    </a>
                </div>

                <div class="mt-8 space-y-3" data-reveal style="--reveal-delay: 240ms">
                    @foreach ($site['offices'] as $office)
                        <div class="flex items-start justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white/70 p-4 backdrop-blur-sm">
                            <div class="flex gap-3">
                                <x-icon name="pin" class="mt-0.5 h-4 w-4 shrink-0 text-ice" />
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">{{ $office['label'] }}</p>
                                    <p class="mt-1 text-xs font-medium text-slate-500">{{ $office['address'] }}</p>
                                    <a href="tel:{{ $office['phone'] }}" class="mt-1 inline-flex text-xs font-semibold text-ink transition hover:text-ice">{{ $office['phone_display'] }}</a>
                                </div>
                            </div>
                            <a href="{{ $office['map'] }}" target="_blank" rel="noopener" aria-label="Open {{ $office['city'] }} office in Google Maps" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-400 transition hover:border-ice hover:text-ice">
                                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    @endforeach
                </div>

                <p class="mt-6 flex items-center gap-2 text-[11px] text-slate-400" data-reveal style="--reveal-delay: 280ms">
                    <x-icon name="clock" class="h-3.5 w-3.5" />
                    {{ $site['hours'] }}
                </p>
            </div>

            <div class="relative lg:self-start" data-reveal style="--reveal-delay: 140ms">
                <div class="pointer-events-none absolute -inset-x-6 -bottom-6 top-16 rounded-[2rem] border border-ice/15 bg-white/40"></div>

                <div class="relative overflow-hidden rounded-3xl border border-white/40 bg-white shadow-soft">
                    <div class="relative overflow-hidden bg-ink px-6 py-6 text-white sm:px-8">
                        <div class="pointer-events-none absolute -right-10 -top-12 text-white/[0.05]">
                            <x-icon name="snowflake" class="h-44 w-44" />
                        </div>
                        <div class="pointer-events-none absolute -bottom-16 left-1/3 h-32 w-32 rounded-full bg-ice/20 blur-3xl"></div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ice-bright">Project enquiry</p>
                        <h3 class="mt-2 font-display text-2xl font-semibold tracking-[-0.03em]">Request a quote</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-white/45">Site survey · Installation · Maintenance</p>
                    </div>

                    <div class="p-6 sm:p-8">
                        @if (session('status'))
                            <div class="mb-6 flex gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
                                <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                                <p class="leading-relaxed">{{ session('status') }}</p>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mb-6 flex gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                                <x-icon name="shield" class="mt-0.5 h-5 w-5 shrink-0 text-red-500" />
                                <p class="leading-relaxed">Please check the highlighted fields and try again.</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}" id="enquiry-form" class="grid scroll-mt-28 gap-5 sm:grid-cols-2" data-contact-form>
                            @csrf

                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div>
                                <label for="name" class="form-label">Full name <span class="text-flame">*</span></label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autocomplete="name"
                                    placeholder="e.g. Adewale Johnson"
                                    @class(['form-input', 'form-field-error' => $errors->has('name')])
                                >
                                @error('name')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="form-label">Phone / WhatsApp <span class="text-flame">*</span></label>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    required
                                    inputmode="tel"
                                    autocomplete="tel"
                                    placeholder="e.g. 0803 000 0000"
                                    @class(['form-input', 'form-field-error' => $errors->has('phone')])
                                >
                                @error('phone')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="form-label">Email <span class="font-normal normal-case tracking-normal text-slate-400">(optional)</span></label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    placeholder="you@company.com"
                                    @class(['form-input', 'form-field-error' => $errors->has('email')])
                                >
                                @error('email')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="service" class="form-label">Service needed <span class="text-flame">*</span></label>
                                <select
                                    id="service"
                                    name="service"
                                    required
                                    @class(['form-input', 'form-field-error' => $errors->has('service')])
                                >
                                    <option value="" disabled @selected(! old('service'))>Select a service</option>
                                    @foreach ($site['services'] as $service)
                                        <option value="{{ $service['title'] }}" @selected(old('service') === $service['title'])>{{ $service['title'] }}</option>
                                    @endforeach
                                    <option value="Maintenance & repairs" @selected(old('service') === 'Maintenance & repairs')>Maintenance &amp; repairs</option>
                                    <option value="Other / not sure" @selected(old('service') === 'Other / not sure')>Other / not sure</option>
                                </select>
                                @error('service')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="message" class="form-label">Project details <span class="text-flame">*</span></label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="4"
                                    required
                                    placeholder="Tell us about the site, product, size or timeline…"
                                    @class(['form-input resize-none', 'form-field-error' => $errors->has('message')])
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <button type="submit" data-submit-button class="btn btn-primary w-full !rounded-xl">
                                    <span data-submit-label>Send enquiry</span>
                                    <x-icon name="arrow-up-right" class="h-4 w-4" data-submit-icon />
                                </button>
                                <p class="mt-3 text-center text-[11px] leading-relaxed text-slate-400">
                                    We use your details only to respond to this enquiry. No spam, ever.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
