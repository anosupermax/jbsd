<form method="POST" action="{{ route('interest.store') }}" data-interest-form class="mt-4 w-full max-w-3xl rounded-2xl border border-white/10 bg-white/5 p-4 text-left backdrop-blur-md">
    @csrf
    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden">
    <input type="hidden" name="title" value="" data-interest-field="title">
    <input type="hidden" name="category" value="" data-interest-field="category">
    <input type="hidden" name="type" value="" data-interest-field="type">

    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-ice-bright">Interested in this product or service?</p>
    <p class="mt-1 text-xs leading-relaxed text-white/50" data-interest-label>Enter your email and phone number and our team will get in touch.</p>

    @if ($errors->has('email') || $errors->has('phone'))
        <p class="mt-2 text-xs font-medium text-red-300">{{ $errors->first('email') ?: $errors->first('phone') }}</p>
    @endif

    <div class="mt-3 grid gap-2.5 sm:grid-cols-[1fr_1fr_auto]">
        <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" placeholder="Email address" aria-label="Email address" class="w-full rounded-xl border border-white/15 bg-white/10 px-3.5 py-3 text-sm text-white placeholder:text-white/35 focus:border-ice-bright focus:outline-none">
        <input type="tel" name="phone" value="{{ old('phone') }}" required maxlength="30" placeholder="Phone number" aria-label="Phone number" class="w-full rounded-xl border border-white/15 bg-white/10 px-3.5 py-3 text-sm text-white placeholder:text-white/35 focus:border-ice-bright focus:outline-none">
        <button type="submit" class="btn btn-primary whitespace-nowrap !px-5 !py-3 !text-xs">
            I am interested
            <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
        </button>
    </div>
</form>
