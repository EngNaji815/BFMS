@extends('layouts.Admin-Master')

@section('title', 'Manage Customers')

@section('content')
<div class="space-y-6">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-5 p-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-start gap-4">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-8 9a4 4 0 014-4h0a4 4 0 014 4v1H8v-1zM18 8a2 2 0 100 4 2 2 0 000-4zm2 9.5V19h-2M3 19v-1.5A3.5 3.5 0 016.5 14H7"/>
                    </svg>
                </div>
             <div>
                    <div class="mb-1 flex items-center gap-2">
                        <h1 class="text-2xl font-bold text-slate-900">Customers</h1>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            Client Network
                        </span>
                    </div>

                    <p class="max-w-2xl text-sm leading-6 text-slate-500">
                        Manage customer accounts, statuses, and personal details across the system.
                    </p>
                </div>
            </div>

            <button id="open-add-customer-modal"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Customer
            </button>
        </div>

        <div class="grid border-t border-slate-200 sm:grid-cols-3">
            <div class="p-4 sm:border-r sm:border-slate-200">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Customers</p>
                <p class="mt-1 text-xl font-bold text-slate-900">{{ $customers->count() }}</p>
            </div>

            <div class="border-t border-slate-200 p-4 sm:border-r sm:border-t-0">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Active Customers</p>
                <p class="mt-1 text-xl font-bold text-emerald-600">
                    {{ $customers->filter(fn($customer) => $customer->user?->is_active)->count() }}
                </p>
            </div>

            <div class="border-t border-slate-200 p-4 sm:border-t-0">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Inactive Customers</p>
                <p class="mt-1 text-xl font-bold text-slate-600">
                    {{ $customers->filter(fn($customer) => !$customer->user?->is_active)->count() }}
                </p>
            </div>
        </div>
    </section>

    <section class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:flex-row md:items-center">
        <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>

            <input id="customer-search"
                type="search"
                placeholder="Search by name, email or phone..."
                class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>

        <select id="customer-status-filter"
            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-600 outline-none focus:border-emerald-400">
            <option value="">All statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <button id="clear-customer-filters"
            class="hidden rounded-xl px-4 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
            Clear
        </button>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Customer Accounts</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    <span id="visible-customer-count">{{ $customers->count() }}</span> customers displayed
                </p>
            </div>
        </div>

        @if($customers->isEmpty())
            <div class="flex flex-col items-center px-6 py-16 text-center">
                <div class="mb-4 flex size-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                    <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-8 9a4 4 0 014-4h0a4 4 0 014 4v1H8v-1zM18 8a2 2 0 100 4 2 2 0 000-4zm2 9.5V19h-2M3 19v-1.5A3.5 3.5 0 016.5 14H7"/>
                    </svg>
                </div>

                <h3 class="font-semibold text-slate-900">No customers yet</h3>
                <p class="mt-1 text-sm text-slate-500">Create the first customer profile to get started.</p>
            </div>
        @else
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Customer</th>
                            <th class="px-5 py-3 font-semibold">Contact</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Added</th>
                            <th class="px-5 py-3 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($customers as $customer)
                            @php
                                $fullName = trim(($customer->First_name ?? '') . ' ' . ($customer->Last_name ?? '')) ?: 'Customer';
                                $isActive = (bool) $customer->user?->is_active;
                            @endphp

                            <tr class="customer-row transition hover:bg-slate-50/70"
                                data-name="{{ strtolower($fullName) }}"
                                data-email="{{ strtolower($customer->user?->email ?? '') }}"
                                data-phone="{{ strtolower($customer->phone ?? '') }}"
                                data-status="{{ $isActive ? 'active' : 'inactive' }}">

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-sm font-bold text-white">
                                            {{ strtoupper(substr($fullName, 0, 1)) }}
                                        </div>

                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $fullName }}</p>
                                            <p class="text-xs text-slate-400">Customer #{{ $customer->id }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="text-slate-700">{{ $customer->user?->email }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">
                                        {{ $customer->phone ?: 'No phone' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold
                                        {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        <span class="size-1.5 rounded-full {{ $isActive ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-500">
                                    {{ $customer->created_at?->format('M d, Y') ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-1">
                                        <a href="{{ route('customers.show', $customer) }}"
                                            class="flex size-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                                            title="View">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z"/>
                                                <circle cx="12" cy="12" r="2.25" stroke-width="2"/>
                                            </svg>
                                        </a>

                                        <button type="button"
                                            class="open-edit-customer flex size-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-blue-50 hover:text-blue-600"
                                            data-id="{{ $customer->id }}"
                                            data-first-name="{{ $customer->First_name ?? '' }}"
                                            data-last-name="{{ $customer->Last_name ?? '' }}"
                                            data-email="{{ $customer->user?->email ?? '' }}"
                                            data-phone="{{ $customer->phone ?? '' }}"
                                            data-address="{{ $customer->address ?? '' }}"
                                            data-birth-date="{{ $customer->birth_date?->format('Y-m-d') ?? '' }}"
                                            data-is-active="{{ $customer->user?->is_active ? 1 : 0 }}"
                                            title="Edit">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 3.487a2.1 2.1 0 013 2.97L8.4 17.92 4 19l1.08-4.4L16.862 3.487z"/>
                                            </svg>
                                        </button>

                                        <button type="button"
                                            class="open-delete-customer flex size-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600"
                                            data-id="{{ $customer->id }}"
                                            data-name="{{ $fullName }}"
                                            title="Delete">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12m-10 0 1 13h6l1-13M9 7V4h6v3"/>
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
                @foreach($customers as $customer)
                    @php
                        $fullName = trim(($customer->First_name ?? '') . ' ' . ($customer->Last_name ?? '')) ?: 'Customer';
                        $isActive = (bool) $customer->user?->is_active;
                    @endphp

                    <article class="customer-card p-4"
                        data-name="{{ strtolower($fullName) }}"
                        data-email="{{ strtolower($customer->user?->email ?? '') }}"
                        data-phone="{{ strtolower($customer->phone ?? '') }}"
                        data-status="{{ $isActive ? 'active' : 'inactive' }}">
                        <div class="flex items-start gap-3">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-sm font-bold text-white">
                                {{ strtoupper(substr($fullName, 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h3 class="font-semibold text-slate-900">{{ $fullName }}</h3>
                                        <p class="truncate text-sm text-slate-500">{{ $customer->user?->email }}</p>
                                    </div>

                                    <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $isActive ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>

                                <div class="mt-4 flex items-center justify-between">
                                    <p class="text-xs text-slate-400">{{ $customer->phone ?: 'No phone number' }}</p>

                                    <div class="flex gap-1">
                                        <a href="{{ route('customers.show', $customer) }}"
                                            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100"
                                            title="View">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z"/>
                                                <circle cx="12" cy="12" r="2.25" stroke-width="2"/>
                                            </svg>
                                        </a>

                                        <button type="button"
                                            class="open-edit-customer flex size-9 items-center justify-center rounded-lg text-blue-500 hover:bg-blue-50"
                                            data-id="{{ $customer->id }}"
                                            data-first-name="{{ $customer->First_name ?? '' }}"
                                            data-last-name="{{ $customer->Last_name ?? '' }}"
                                            data-email="{{ $customer->user?->email ?? '' }}"
                                            data-phone="{{ $customer->phone ?? '' }}"
                                            data-address="{{ $customer->address ?? '' }}"
                                            data-birth-date="{{ $customer->birth_date?->format('Y-m-d') ?? '' }}"
                                            data-is-active="{{ $customer->user?->is_active ? 1 : 0 }}"
                                            title="Edit">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 3.487a2.1 2.1 0 013 2.97L8.4 17.92 4 19l1.08-4.4L16.862 3.487z"/>
                                            </svg>
                                        </button>

                                        <button type="button"
                                            class="open-delete-customer flex size-9 items-center justify-center rounded-lg text-red-500 hover:bg-red-50"
                                            data-id="{{ $customer->id }}"
                                            data-name="{{ $fullName }}"
                                            title="Delete">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12m-10 0 1 13h6l1-13M9 7V4h6v3"/>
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

        <div id="no-customer-results" class="hidden px-6 py-12 text-center">
            <svg class="mx-auto mb-3 size-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="font-medium text-slate-700">No customers found</p>
            <p class="mt-1 text-sm text-slate-400">Try changing your search or filters.</p>
        </div>
    </section>
</div>

@include('admin.Manage_Customers.Add_Customer')
@include('admin.Manage_Customers.Edit_Customer')
@include('admin.Manage_Customers.Delete_Customer')
<script src="{{ asset('assets/customers.js') }}"></script>
@endsection
