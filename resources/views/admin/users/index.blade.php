@extends('admin.layouts.app')

@section('title', 'Administrators')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-slate-400">Access control</p>
            <h2 class="mt-1 font-display text-2xl font-bold tracking-[-0.04em] text-ink">Administrators</h2>
            <p class="mt-1 text-sm text-steel">People who can sign in and manage the website.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-dark shrink-0 !px-4 !py-2.5 !text-xs">
            <x-icon name="plus" class="h-4 w-4" />
            Add administrator
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-100 bg-slate-50/70 text-[10px] uppercase tracking-[0.14em] text-slate-400">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Name</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Added</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="transition hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-frost font-display text-xs font-bold text-ice">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>
                                    <span class="font-semibold text-ink">{{ $user->name }}</span>
                                    @if ($user->is(auth()->user()))
                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[9px] font-semibold uppercase tracking-[0.1em] text-slate-500">You</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500">{{ $user->email }}</td>
                            <td class="px-5 py-4 text-xs text-slate-400">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex h-8 items-center rounded-full border border-slate-200 px-3 text-[11px] font-semibold text-slate-500 transition hover:border-ice hover:text-ice">Edit</a>
                                    @unless ($user->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this administrator account?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex h-8 items-center rounded-full border border-red-200 px-3 text-[11px] font-semibold text-red-500 transition hover:bg-red-500 hover:text-white">Delete</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-5 py-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection
