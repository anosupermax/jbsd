@extends('admin.layouts.app')

@section('title', $user->exists ? 'Edit administrator' : 'Add administrator')

@section('content')
    <div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-400 transition hover:text-ink">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" />
            All administrators
        </a>
        <h2 class="mt-3 font-display text-2xl font-bold tracking-[-0.04em] text-ink">{{ $user->exists ? 'Edit administrator' : 'Add administrator' }}</h2>
        <p class="mt-1 text-sm text-steel">{{ $user->exists ? 'Update account details or set a new password.' : 'Create a new account with full admin access.' }}</p>
    </div>

    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="mt-8 max-w-xl">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-card sm:p-6">
            <div>
                <label for="name" class="form-label">Full name <span class="text-flame">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" @class(['form-input', 'form-field-error' => $errors->has('name')])>
                @error('name')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="form-label">Email address <span class="text-flame">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email" @class(['form-input', 'form-field-error' => $errors->has('email')])>
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="form-label">Password {{ $user->exists ? '' : '*' }}</label>
                <input type="password" id="password" name="password" autocomplete="new-password" @required(! $user->exists) @class(['form-input', 'form-field-error' => $errors->has('password')])>
                @if ($user->exists)
                    <p class="mt-1.5 text-[11px] text-slate-400">Leave blank to keep the current password.</p>
                @endif
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Confirm password {{ $user->exists ? '' : '*' }}</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" @required(! $user->exists) class="form-input">
            </div>
        </div>

        <div class="mt-5 flex items-center gap-3">
            <button type="submit" class="btn btn-dark !px-5 !py-3 !text-xs">
                {{ $user->exists ? 'Save changes' : 'Create administrator' }}
                <x-icon name="check" class="h-4 w-4" />
            </button>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-slate-400 transition hover:text-ink">Cancel</a>
        </div>
    </form>
@endsection
