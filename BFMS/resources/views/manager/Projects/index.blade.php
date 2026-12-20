
@extends('layouts.Manager-Master')

@section('title', 'My Projects')
@section('page-title', 'My Projects')

@section('content')

    {{-- ==================== Page Header ==================== --}}
    <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                My Projects
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                View and manage all projects assigned to you.
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-xs font-medium text-slate-500">
                Total Assigned Projects
            </p>

            <p class="mt-1 text-2xl font-bold text-slate-900">
                {{ $projects->count() }}
            </p>
        </div>

    </div>


    {{-- ==================== Projects Grid ==================== --}}
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">

        @forelse ($projects as $project)

            {{-- Project Card --}}
            <div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                {{-- Card Header --}}
                <div class="border-b border-slate-100 bg-slate-50/70 p-5">

                    <div class="mb-3 flex items-start justify-between gap-3">

                        {{-- Project Code --}}
                        <span class="rounded-lg bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">
                            {{ $project->project_code }}
                        </span>

                        {{-- Project Status --}}
                        @php
                            $statusStyles = [
                                'Active'    => 'bg-green-100 text-green-700',
                                'Pending'   => 'bg-amber-100 text-amber-700',
                                'Completed' => 'bg-blue-100 text-blue-700',
                                'Cancelled' => 'bg-red-100 text-red-700',
                            ];

                            $statusClass = $statusStyles[$project->status]
                                ?? 'bg-slate-100 text-slate-700';
                        @endphp

                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                            {{ $project->status }}
                        </span>

                    </div>

                    {{-- Project Name --}}
                    <h2 class="text-lg font-bold text-slate-900">
                        {{ $project->name }}
                    </h2>

                    {{-- Project Description --}}
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        {{ $project->description
                            ? \Illuminate\Support\Str::limit($project->description, 100)
                            : 'No project description available.' }}
                    </p>

                </div>


                {{-- ==================== Card Body ==================== --}}
                <div class="space-y-4 p-5">

                    {{-- Customer Information --}}
                    <div class="flex items-start gap-3">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M17 20h5v-2a4 4 0 00-5.5-3.7M9 20H2v-2a4 4 0 017-2.6M15 7a4 4 0 11-8 0 4 4 0 018 0zm6 4a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs text-slate-400">
                                Customer
                            </p>

                            <p class="truncate text-sm font-semibold text-slate-700">
                                {{ $project->customer->First_name ?? '' }}
                                {{ $project->customer->Last_name ?? 'N/A' }}
                            </p>
                        </div>

                    </div>


                    {{-- Project Location --}}
                    <div class="flex items-start gap-3">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs text-slate-400">
                                Location
                            </p>

                            <p class="truncate text-sm font-semibold text-slate-700">
                                {{ $project->location ?? 'Not specified' }}
                            </p>
                        </div>

                    </div>


                    {{-- Project Dates --}}
                    <div class="grid grid-cols-2 gap-3">

                        {{-- Start Date --}}
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-slate-400">
                                Start Date
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-700">
                                {{ $project->planned_start_date?->format('d M Y') ?? 'N/A' }}
                            </p>
                        </div>

                        {{-- Expected End Date --}}
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-xs text-slate-400">
                                Expected End
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-700">
                                {{ $project->planned_end_date?->format('d M Y') ?? 'Not set' }}
                            </p>
                        </div>

                    </div>


                    {{-- Assigned Employees Count --}}
                    <div class="flex items-center justify-between rounded-xl border border-slate-100 p-3">

                        <div>
                            <p class="text-xs text-slate-400">
                                Assigned Employees
                            </p>

                            <p class="mt-1 text-xl font-bold text-slate-900">
                                {{ $project->employees->count() }}
                            </p>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-violet-50 text-violet-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm14 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"
                                />
                            </svg>
                        </div>

                    </div>

                </div>


                {{-- ==================== Card Footer ==================== --}}
                <div class="border-t border-slate-100 p-4">

                    <a
                        href="{{ route('manager.projects.show', $project->id) }}"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >
                        View Details

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5l7 7-7 7"
                            />
                        </svg>
                    </a>

                </div>

            </div>

        @empty

            {{-- ==================== Empty State ==================== --}}
            <div class="col-span-full rounded-2xl border-2 border-dashed border-slate-200 bg-white px-6 py-16 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-500">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 7h5l2 2h11v10H3V7z"
                        />
                    </svg>
                </div>

                <h3 class="mt-5 text-lg font-bold text-slate-900">
                    No Projects Assigned Yet
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                    You currently don't have any projects assigned to you.
                    Once the administrator assigns a project, it will appear here.
                </p>

            </div>

        @endforelse

    </div>

@endsection
