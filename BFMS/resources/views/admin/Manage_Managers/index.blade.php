@extends('layouts.Admin-Master')

@section('title', 'Manage Managers')

@section('content')
<div class="space-y-6">

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="flex flex-col gap-5 p-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-start gap-4">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white">
                    <i class="fa-solid fa-user-tie text-lg"></i>
                </div>

                <div>
                    <div class="mb-1 flex items-center gap-2">
                        <h1 class="text-2xl font-bold text-slate-900">Managers</h1>
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                            Administrative Access
                        </span>
                    </div>

                    <p class="max-w-2xl text-sm leading-6 text-slate-500">
                        Manage manager accounts, access status and administrative information.
                    </p>
                </div>
            </div>

            <button id="open-add-manager-modal"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                <i class="fa-solid fa-plus"></i>
                Add Manager
            </button>
        </div>

        {{-- Summary --}}
        <div class="grid border-t border-slate-200 sm:grid-cols-3">
            <div class="p-4 sm:border-r sm:border-slate-200">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Managers</p>
                <p class="mt-1 text-xl font-bold text-slate-900">{{ $Managers->count() }}</p>
            </div>

            <div class="border-t border-slate-200 p-4 sm:border-r sm:border-t-0">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Active Accounts</p>
                <p class="mt-1 text-xl font-bold text-emerald-600">
                    {{ $Managers->filter(fn($manager) => $manager->user?->is_active)->count() }}
                </p>
            </div>

            <div class="border-t border-slate-200 p-4 sm:border-t-0">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Inactive Accounts</p>
                <p class="mt-1 text-xl font-bold text-slate-600">
                    {{ $Managers->filter(fn($manager) => !$manager->user?->is_active)->count() }}
                </p>
            </div>
        </div>
    </section>


    {{-- Toolbar --}}
    <section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:flex-row md:items-center">

        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>

            <input id="manager-search"
                type="search"
                placeholder="Search by name, email or phone..."
                class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-100">
        </div>

        <select id="status-filter"
            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-600 outline-none focus:border-slate-400">
            <option value="">All statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <button id="clear-filters"
            class="hidden rounded-xl px-4 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
            Clear
        </button>
    </section>


    {{-- Managers --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Manager Accounts</h2>

                <p class="mt-0.5 text-xs text-slate-500">
                    <span id="visible-count">{{ $Managers->count() }}</span> managers displayed
                </p>
            </div>
        </div>

        @if($Managers->isEmpty())

            <div class="flex flex-col items-center px-6 py-16 text-center">
                <div class="mb-4 flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <i class="fa-solid fa-user-tie text-xl"></i>
                </div>

                <h3 class="font-semibold text-slate-900">No managers yet</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Create the first manager account to get started.
                </p>
            </div>

        @else

            {{-- Desktop --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Manager</th>
                            <th class="px-5 py-3 font-semibold">Contact</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Added</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($Managers as $manager)

                            @php
                                $fullName = $manager->First_name . ' ' . $manager->Last_name;
                                $isActive = (bool) $manager->user?->is_active;
                            @endphp

                            <tr class="manager-row transition hover:bg-slate-50/70"
                                data-name="{{ strtolower($fullName) }}"
                                data-email="{{ strtolower($manager->user?->email ?? '') }}"
                                data-phone="{{ strtolower($manager->phone ?? '') }}"
                                data-status="{{ $isActive ? 'active' : 'inactive' }}">

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-white">
                                            {{ strtoupper(substr($manager->First_name, 0, 1) . substr($manager->Last_name, 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $fullName }}</p>
                                            <p class="text-xs text-slate-400">Manager #{{ $manager->id }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="text-slate-700">{{ $manager->user?->email }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        {{ $manager->phone ?: 'No phone' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                                        {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        <span class="size-1.5 rounded-full
                                            {{ $isActive ? 'bg-emerald-500' : 'bg-slate-400' }}">
                                        </span>
                                        {{ $isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-500">
                                    {{ $manager->created_at->format('M d, Y') }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-1">

                                        {{-- View --}}
                                        <a href="{{ route('managers.show', $manager) }}"
                                            class="flex size-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                                            title="View">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z"/>
                                                <circle cx="12" cy="12" r="2.25" stroke-width="2"/>
                                            </svg>
                                        </a>

                                        <button type="button"
                                            class="open-edit-manager flex size-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-blue-50 hover:text-blue-600"
                                            data-id="{{ $manager->id }}"
                                            data-first-name="{{ $manager->First_name }}"
                                            data-last-name="{{ $manager->Last_name }}"
                                            data-email="{{ $manager->user?->email ?? '' }}"
                                            data-phone="{{ $manager->phone ?? '' }}"
                                            data-address="{{ $manager->address ?? '' }}"
                                            data-birth-date="{{ $manager->birth_date?->format('Y-m-d') ?? '' }}"
                                            title="Edit">

                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16.862 3.487a2.1 2.1 0 013 2.97L8.4 17.92 4 19l1.08-4.4L16.862 3.487z"/>
                                            </svg>
                                        </button>

                                        {{-- Delete --}}
                                        <button type="button"
                                            class="open-delete-manager flex size-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600"
                                            data-id="{{ $manager->id }}"
                                            data-name="{{ $fullName }}"
                                            title="Delete">

                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 7h12m-10 0 1 13h6l1-13M9 7V4h6v3"/>
                                            </svg>
                                        </button>

                                    </div>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 md:hidden">

                @foreach($Managers as $manager)

                    @php
                        $fullName = $manager->First_name . ' ' . $manager->Last_name;
                        $isActive = (bool) $manager->user?->is_active;
                    @endphp

                    <article class="manager-card p-4"
                        data-name="{{ strtolower($fullName) }}"
                        data-email="{{ strtolower($manager->user?->email ?? '') }}"
                        data-phone="{{ strtolower($manager->phone ?? '') }}"
                        data-status="{{ $isActive ? 'active' : 'inactive' }}">

                        <div class="flex items-start gap-3">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-white">
                                {{ strtoupper(substr($manager->First_name, 0, 1) . substr($manager->Last_name, 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h3 class="font-semibold text-slate-900">{{ $fullName }}</h3>
                                        <p class="truncate text-sm text-slate-500">
                                            {{ $manager->user?->email }}
                                        </p>
                                    </div>

                                    <span class="rounded-full px-2 py-1 text-xs font-semibold
                                        {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>

                                <div class="mt-4 flex items-center justify-between">
                                    <p class="text-xs text-slate-400">
                                        {{ $manager->phone ?: 'No phone number' }}
                                    </p>

                                    <div class="flex gap-1">

                                        <a href="{{ route('managers.show', $manager) }}"
                                            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100"
                                            title="View">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z"/>
                                                <circle cx="12" cy="12" r="2.25" stroke-width="2"/>
                                            </svg>
                                        </a>

                                        <button type="button"
                                            class="open-edit-manager flex size-9 items-center justify-center rounded-lg text-blue-500 hover:bg-blue-50"
                                            data-id="{{ $manager->id }}"
                                            data-first-name="{{ $manager->First_name }}"
                                            data-last-name="{{ $manager->Last_name }}"
                                            data-email="{{ $manager->user?->email ?? '' }}"
                                            data-phone="{{ $manager->phone ?? '' }}"
                                            data-address="{{ $manager->address ?? '' }}"
                                            data-birth-date="{{ $manager->birth_date?->format('Y-m-d') ?? '' }}"
                                            title="Edit">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16.862 3.487a2.1 2.1 0 013 2.97L8.4 17.92 4 19l1.08-4.4L16.862 3.487z"/>
                                            </svg>
                                        </button>

                                        <button type="button"
                                            class="open-delete-manager flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50"
                                            data-id="{{ $manager->id }}"
                                            data-name="{{ $fullName }}"
                                            title="Delete">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 7h12m-10 0 1 13h6l1-13M9 7V4h6v3"/>
                                            </svg>
                                        </button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>

                @endforeach

            </div>

        @endif

        <div id="no-filter-results" class="hidden px-6 py-12 text-center">
            <i class="fa-solid fa-magnifying-glass mb-3 text-2xl text-slate-300"></i>
            <p class="font-medium text-slate-700">No managers found</p>
            <p class="mt-1 text-sm text-slate-400">
                Try changing your search or filters.
            </p>
        </div>

    </section>

</div>




@include('admin.Manage_Managers.Add_Manager')
@include('admin.Manage_Managers.Edit_Manager')
@include('admin.Manage_Managers.Delete_Manager')
<script src="{{ asset('build/assets/AdminScrpt_managers.js') }}"></script>

@endsection