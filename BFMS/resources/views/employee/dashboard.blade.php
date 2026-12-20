
@extends('layouts.Employee-Master')

@section('title', 'Employee Dashboard')

@section('content')

{{-- Welcome Header --}}
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900">
        Welcome, {{ $employee->First_name }}!
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Here's an overview of your work and assigned tasks.
    </p>
</div>


{{-- Task Statistics --}}
<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

    @php
        $statCards = [
            [
                'label' => 'Total Tasks',
                'value' => $statistics['total'],
                'icon' => 'clipboard-list',
                'color' => 'blue',
            ],
            [
                'label' => 'Pending',
                'value' => $statistics['pending'],
                'icon' => 'clock',
                'color' => 'amber',
            ],
            [
                'label' => 'In Progress',
                'value' => $statistics['in_progress'],
                'icon' => 'activity',
                'color' => 'indigo',
            ],
            [
                'label' => 'Completed',
                'value' => $statistics['completed'],
                'icon' => 'check-circle',
                'color' => 'green',
            ],
            [
                'label' => 'Overdue',
                'value' => $statistics['overdue'],
                'icon' => 'alert-circle',
                'color' => 'red',
            ],
        ];

        $statColors = [
            'blue' => 'bg-blue-50 text-blue-600',
            'amber' => 'bg-amber-50 text-amber-600',
            'indigo' => 'bg-indigo-50 text-indigo-600',
            'green' => 'bg-green-50 text-green-600',
            'red' => 'bg-red-50 text-red-600',
        ];
    @endphp

    @foreach ($statCards as $card)
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500">
                    {{ $card['label'] }}
                </span>

                <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $statColors[$card['color']] }}">
                    @if ($card['icon'] === 'clipboard-list')
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    @elseif ($card['icon'] === 'clock')
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="M12 7v5l3 2"/>
                        </svg>
                    @elseif ($card['icon'] === 'activity')
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h4l3-8 4 16 3-8h4"/>
                        </svg>
                    @elseif ($card['icon'] === 'check-circle')
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12l3 3 5-6"/>
                        </svg>
                    @else
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9L2.8 17a2 2 0 001.7 3h15a2 2 0 001.7-3l-7.5-13.1a2 2 0 00-3.4 0z"/>
                        </svg>
                    @endif
                </div>
            </div>

            <p class="mt-4 text-3xl font-bold text-slate-900">
                {{ $card['value'] }}
            </p>
        </div>
    @endforeach

</div>


{{-- Current Project --}}
<div class="mb-8">
    <div class="mb-4">
        <h2 class="text-lg font-bold text-slate-900">
            My Current Project
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Basic information about your assigned project.
        </p>
    </div>

    @if ($employee->project)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-start">

                <div>
                    <div class="mb-3 inline-flex items-center rounded-lg bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                        {{ $employee->project->project_code }}
                    </div>

                    <h3 class="text-xl font-bold text-slate-900">
                        {{ $employee->project->name }}
                    </h3>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                        {{ $employee->project->description ?: 'No project description available.' }}
                    </p>
                </div>

                <span class="inline-flex w-fit rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                    {{ $employee->project->status }}
                </span>

            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-medium text-slate-400">Project Location</p>
                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        {{ $employee->project->location ?: 'Not specified' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-400">Expected End Date</p>
                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        {{ $employee->project->planned_end_date?->format('M d, Y') ?? 'Not specified' }}
                    </p>
                </div>

            </div>
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
            <h3 class="font-semibold text-slate-700">
                No Project Assigned
            </h3>
            <p class="mt-2 text-sm text-slate-500">
                You are not currently assigned to any project.
            </p>
        </div>
    @endif
</div>


{{-- My Tasks --}}
<div>
    <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-lg font-bold text-slate-900">
                My Tasks
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Tasks assigned to you in your current project.
            </p>
        </div>

        <span class="text-sm font-medium text-slate-500">
            {{ $tasks->count() }} Tasks
        </span>
    </div>


    @if ($tasks->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <h3 class="font-semibold text-slate-700">
                No Tasks Assigned Yet
            </h3>
            <p class="mt-2 text-sm text-slate-500">
                Your assigned tasks will appear here.
            </p>
        </div>
    @else

        <div class="space-y-4">

            @foreach ($tasks as $task)

                @php
                    $isOverdue = !in_array($task->status, ['Completed', 'Cancelled'])
                        && $task->due_date
                        && $task->due_date->lt(today());

                    $statusColors = [
                        'Pending' => 'bg-amber-50 text-amber-700',
                        'In Progress' => 'bg-blue-50 text-blue-700',
                        'Completed' => 'bg-green-50 text-green-700',
                        'Cancelled' => 'bg-slate-100 text-slate-600',
                    ];

                    $priorityColors = [
                        'Low' => 'bg-slate-100 text-slate-600',
                        'Medium' => 'bg-amber-50 text-amber-700',
                        'High' => 'bg-red-50 text-red-700',
                    ];
                @endphp

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">

                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">

                        <div class="min-w-0 flex-1">

                            <div class="mb-3 flex flex-wrap items-center gap-2">

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$task->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $task->status }}
                                </span>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $priorityColors[$task->priority] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $task->priority }} Priority
                                </span>

                                @if ($isOverdue)
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                        Overdue
                                    </span>
                                @endif

                            </div>

                            <h3 class="text-base font-bold text-slate-900">
                                {{ $task->title }}
                            </h3>

                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                {{ $task->description ?: 'No description provided.' }}
                            </p>

                        </div>

                        <div class="shrink-0 sm:text-right">
                            <p class="text-xs font-medium text-slate-400">
                                Due Date
                            </p>

                            <p class="mt-1 text-sm font-semibold {{ $isOverdue ? 'text-red-600' : 'text-slate-700' }}">
                                {{ $task->due_date?->format('M d, Y') ?? 'Not specified' }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">

                        <div class="text-xs text-slate-400">
                            Started:
                            <span class="font-medium text-slate-600">
                                {{ $task->start_date?->format('M d, Y') ?? 'Not specified' }}
                            </span>
                        </div>

                     
<div class="flex flex-wrap items-center justify-between gap-3">

    @if ($task->completed_at)
        <div class="text-xs font-semibold text-green-600">
            <span class="inline-flex items-center gap-1">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Completed on {{ $task->completed_at->format('M d, Y') }}
            </span>
        </div>
    @elseif (in_array($task->status, ['Pending', 'In Progress']))
        <form
            action="{{ route('employee.tasks.complete', $task->id) }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to complete this task?')"
        >
            @csrf

            <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>

                Complete Task
            </button>
        </form>
    @endif

</div>


                    </div>

                </div>

            @endforeach

        </div>

    @endif
</div>

@endsection
