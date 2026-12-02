@extends('admin.layouts.app')

@section('title', 'Enquiry from '.$inquiry->name)

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-400 transition hover:text-ink">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                All enquiries
            </a>
            <h2 class="mt-3 font-display text-2xl font-bold tracking-[-0.04em] text-ink">{{ $inquiry->name }}</h2>
            <p class="mt-1 text-sm text-steel">{{ $inquiry->service }} · received {{ $inquiry->created_at->format('d M Y, H:i') }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if ($inquiry->email)
                <a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: your enquiry with JBSD International') }}" class="btn btn-dark !px-4 !py-2.5 !text-xs">
                    <x-icon name="mail" class="h-3.5 w-3.5" />
                    Reply by email
                </a>
            @endif
            <a href="tel:{{ $inquiry->phone }}" class="btn btn-light !border !border-slate-200 !px-4 !py-2.5 !text-xs">
                <x-icon name="phone" class="h-3.5 w-3.5" />
                Call
            </a>
        </div>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1.35fr_0.65fr]">
        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-card">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400">Message</p>
                <div class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $inquiry->message }}</div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-card">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400">Contact details</p>

                <dl class="mt-4 divide-y divide-slate-100 text-sm">
                    <div class="grid gap-1 py-3 sm:grid-cols-[8rem_1fr]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.1em] text-slate-400">Name</dt>
                        <dd class="font-medium text-ink">{{ $inquiry->name }}</dd>
                    </div>
                    <div class="grid gap-1 py-3 sm:grid-cols-[8rem_1fr]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.1em] text-slate-400">Phone</dt>
                        <dd><a href="tel:{{ $inquiry->phone }}" class="font-medium text-ink transition hover:text-ice">{{ $inquiry->phone }}</a></dd>
                    </div>
                    <div class="grid gap-1 py-3 sm:grid-cols-[8rem_1fr]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.1em] text-slate-400">Email</dt>
                        <dd>
                            @if ($inquiry->email)
                                <a href="mailto:{{ $inquiry->email }}" class="font-medium text-ink transition hover:text-ice">{{ $inquiry->email }}</a>
                            @else
                                <span class="text-slate-400">Not provided</span>
                            @endif
                        </dd>
                    </div>
                    <div class="grid gap-1 py-3 sm:grid-cols-[8rem_1fr]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.1em] text-slate-400">Service</dt>
                        <dd class="font-medium text-ink">{{ $inquiry->service }}</dd>
                    </div>
                    <div class="grid gap-1 py-3 sm:grid-cols-[8rem_1fr]">
                        <dt class="text-xs font-semibold uppercase tracking-[0.1em] text-slate-400">Received</dt>
                        <dd class="text-slate-500">{{ $inquiry->created_at->format('l, d F Y \a\t H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-card">
                @csrf
                @method('PUT')

                <h3 class="font-display text-sm font-semibold text-ink">Update enquiry</h3>

                <div class="mt-5">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-input">
                        @foreach (['new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $inquiry->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-5">
                    <label for="notes" class="form-label">Internal notes</label>
                    <textarea id="notes" name="notes" rows="5" class="form-input resize-none" placeholder="Call outcome, next steps, quote reference…">{{ old('notes', $inquiry->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px] text-slate-400">Only visible to administrators.</p>
                </div>

                <button type="submit" class="btn btn-dark mt-5 w-full !py-3 !text-xs">Save changes</button>
            </form>

            <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Delete this enquiry permanently?');" class="rounded-2xl border border-red-200 bg-red-50/60 p-5">
                @csrf
                @method('DELETE')
                <p class="text-xs font-semibold text-red-700">Danger zone</p>
                <p class="mt-1 text-[11px] leading-relaxed text-red-600/80">Deleting removes this enquiry and its notes permanently.</p>
                <button type="submit" class="mt-4 inline-flex items-center gap-2 rounded-full border border-red-200 bg-white px-3.5 py-2 text-[11px] font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">
                    <x-icon name="close" class="h-3.5 w-3.5" />
                    Delete enquiry
                </button>
            </form>
        </div>
    </div>
@endsection
