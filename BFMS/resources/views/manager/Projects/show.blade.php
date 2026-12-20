
@extends('layouts.Manager-Master')

@section('title', 'Project Details')
@section('page-title', 'Project Details')

@section('content')

    {{-- Back Navigation --}}
    <div class="mb-6">
        <a href="{{ route('manager.projects.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-indigo-600">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7" />
            </svg>
            Back to My Projects
        </a>
    </div>


    {{-- Success Message --}}



    {{-- Project Overview --}}
    <div class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 bg-slate-50/70 p-6">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div>
                    <span class="mb-3 inline-block rounded-lg bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">
                        {{ $project->project_code }}
                    </span>

                    <h1 class="text-2xl font-bold text-slate-900">
                        {{ $project->name }}
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                        {{ $project->description ?? 'No description available.' }}
                    </p>
                </div>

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

                <span class="rounded-full px-4 py-2 text-xs font-semibold {{ $statusClass }}">
                    {{ $project->status }}
                </span>

            </div>

        </div>


        {{-- Project Information --}}
        <div class="grid gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-medium text-slate-400">Customer</p>
                <p class="mt-2 font-semibold text-slate-800">
                    {{ $project->customer->First_name ?? '' }}
                    {{ $project->customer->Last_name ?? 'N/A' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-400">Location</p>
                <p class="mt-2 font-semibold text-slate-800">
                    {{ $project->location ?? 'Not specified' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-400">Assigned Employees</p>
                <p class="mt-2 font-semibold text-slate-800">
                    {{ $project->employees->count() }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-400">Planned Start Date</p>
                <p class="mt-2 font-semibold text-slate-800">
                    {{ $project->planned_start_date?->format('d M Y') ?? 'Not specified' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-400">Expected End Date</p>
                <p class="mt-2 font-semibold text-slate-800">
                    {{ $project->planned_end_date?->format('d M Y') ?? 'Not specified' }}
                </p>
            </div>

        </div>

    </div>


    {{-- Employees Management --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Section Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-6">

            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    Employees Management
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Manage the employees assigned to this project.
                </p>
            </div>

            <span class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700">
                {{ $project->employees->count() }} Employees
            </span>

        </div>


        <div class="space-y-6 p-6">

            {{-- Assign Employee --}}
            <div class="rounded-xl border border-indigo-100 bg-indigo-50/40 p-5">

                <h3 class="mb-1 text-sm font-bold text-slate-800">
                    Assign New Employee
                </h3>

                <p class="mb-4 text-xs text-slate-500">
                    Select an available employee to add to this project.
                </p>

                <form
                    action="{{ route('manager.projects.employees.assign', $project) }}"
                    method="POST"
                    class="flex flex-col gap-3 sm:flex-row"
                >
                    @csrf

                    <select
                        name="employee_id"
                        required
                        class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                    >
                        <option value="">Select an available employee</option>

                        @foreach ($availableEmployees as $employee)
                            <option
                                value="{{ $employee->id }}"
                                @selected(old('employee_id') == $employee->id)
                            >
                                {{ $employee->First_name }}
                                {{ $employee->Last_name }}
                                — {{ $employee->specialization }}
                            </option>
                        @endforeach

                    </select>

                    <button
                        type="submit"
                        @disabled($availableEmployees->isEmpty())
                        class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Assign Employee
                    </button>

                </form>

                @error('employee_id')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @if ($availableEmployees->isEmpty())
                    <p class="mt-3 text-xs text-slate-500">
                        No available employees at the moment.
                    </p>
                @endif

            </div>


            {{-- Assigned Employees List --}}
            <div>

                <h3 class="mb-4 text-sm font-bold text-slate-800">
                    Current Project Team
                </h3>

                @forelse ($project->employees as $employee)

                    <div class="mb-3 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 p-4">

                        {{-- Employee Information --}}
                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-sm font-bold text-indigo-600">
                                {{ strtoupper(substr($employee->First_name, 0, 1)) }}{{ strtoupper(substr($employee->Last_name, 0, 1)) }}
                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-semibold text-slate-800">
                                    {{ $employee->First_name }}
                                    {{ $employee->Last_name }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $employee->specialization }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $employee->phone ?? 'No phone number' }}
                                </p>

                            </div>

                        </div>


                        {{-- Remove Employee --}}
                        <form
                            action="{{ route('manager.projects.employees.remove', [$project, $employee]) }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-lg px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                            >
                                Remove
                            </button>

                        </form>

                    </div>

                @empty

                    <div class="rounded-xl border-2 border-dashed border-slate-200 px-4 py-10 text-center">

                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm14 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                            </svg>
                        </div>

                        <p class="text-sm font-semibold text-slate-600">
                            No Employees Assigned
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Assign employees using the form above.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

    
{{-- ==================== Tasks Management ==================== --}}
<div class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Section Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-6">

        <div>
            <h2 class="text-lg font-bold text-slate-900">
                Tasks Management
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Create, assign and track project tasks.
            </p>
        </div>

        <span class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700">
            {{ $project->tasks->count() }} Tasks
        </span>

    </div>


    <div class="space-y-6 p-6">

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="mb-2 text-sm font-semibold text-red-700">
                    Please check the following errors:
                </p>

                <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- Add New Task --}}
        <div class="rounded-xl border border-indigo-100 bg-indigo-50/40 p-5">

            <h3 class="mb-1 text-sm font-bold text-slate-800">
                Create New Task
            </h3>

            <p class="mb-5 text-xs text-slate-500">
                Assign a task to an employee working on this project.
            </p>

            <form
                action="{{ route('manager.projects.tasks.store', $project) }}"
                method="POST"
                class="space-y-4"
            >
                @csrf

                <div class="grid gap-4 md:grid-cols-2">

                    {{-- Task Title --}}
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Task Title *
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            maxlength="255"
                            placeholder="e.g. Install electrical wiring"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >
                    </div>


                    {{-- Description --}}
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="3"
                            placeholder="Describe the task..."
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                        >{{ old('description') }}</textarea>
                    </div>


                    {{-- Employee --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Assigned Employee *
                        </label>

                        <select
                            name="employee_id"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500"
                        >
                            <option value="">Select Employee</option>

                            @foreach ($project->employees as $employee)
                                <option
                                    value="{{ $employee->id }}"
                                    @selected(old('employee_id') == $employee->id)
                                >
                                    {{ $employee->First_name }}
                                    {{ $employee->Last_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    {{-- Priority --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Priority *
                        </label>

                        <select
                            name="priority"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500"
                        >
                            <option value="Low" @selected(old('priority', 'Medium') === 'Low')>
                                Low
                            </option>

                            <option value="Medium" @selected(old('priority', 'Medium') === 'Medium')>
                                Medium
                            </option>

                            <option value="High" @selected(old('priority') === 'High')>
                                High
                            </option>
                        </select>
                    </div>


                    {{-- Start Date --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Start Date
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            value="{{ old('start_date') }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500"
                        >
                    </div>


                    {{-- Due Date --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Due Date *
                        </label>

                        <input
                            type="date"
                            name="due_date"
                            value="{{ old('due_date') }}"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500"
                        >
                    </div>

                </div>


                {{-- Initial Status --}}
                <input type="hidden" name="status" value="Pending">


                <div class="flex justify-end border-t border-indigo-100 pt-4">

                    <button
                        type="submit"
                        @disabled($project->employees->isEmpty())
                        class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Create Task
                    </button>

                </div>

                @if ($project->employees->isEmpty())
                    <p class="text-right text-xs text-amber-600">
                        Assign employees to this project before creating tasks.
                    </p>
                @endif

            </form>

        </div>


        {{-- Tasks List --}}
        <div>

            <div class="mb-4">
                <h3 class="text-sm font-bold text-slate-800">
                    Project Tasks
                </h3>
            </div>


            @forelse ($project->tasks->sortByDesc('created_at') as $task)

                @php
                    $statusStyles = [
                        'Pending'     => 'bg-amber-100 text-amber-700',
                        'In Progress' => 'bg-blue-100 text-blue-700',
                        'Completed'   => 'bg-green-100 text-green-700',
                        'Cancelled'   => 'bg-red-100 text-red-700',
                    ];

                    $priorityStyles = [
                        'Low'    => 'bg-slate-100 text-slate-600',
                        'Medium' => 'bg-orange-100 text-orange-700',
                        'High'   => 'bg-red-100 text-red-700',
                    ];
                @endphp


                <div class="mb-4 rounded-xl border border-slate-200 p-5">

                    {{-- Task Information --}}
                    <div class="flex flex-wrap items-start justify-between gap-4">

                        <div class="min-w-0 flex-1">

                            <h4 class="font-bold text-slate-900">
                                {{ $task->title }}
                            </h4>

                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                {{ $task->description ?? 'No description provided.' }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$task->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $task->status }}
                                </span>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $priorityStyles[$task->priority] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $task->priority }} Priority
                                </span>

                            </div>

                        </div>


                        {{-- Actions --}}
                        <div class="flex shrink-0 items-center gap-2">

                          <button
    type="button"
    data-edit-task-open="editTaskModal-{{ $task->id }}"
    class="rounded-lg border border-indigo-200 px-4 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50"
>
    Edit
</button>


                            {{-- Delete Task --}}
                            <form
                                action="{{ route('manager.projects.tasks.destroy', [$project, $task]) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-200 px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>

                    </div>


                    {{-- Task Footer --}}
                    <div class="mt-5 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-3">

                        <div>
                            <p class="text-xs text-slate-400">
                                Assigned Employee
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-700">
                                {{ $task->employee->First_name ?? '' }}
                                {{ $task->employee->Last_name ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">
                                Start Date
                            </p>

                            <p class="mt-1 text-sm font-semibold text-slate-700">
                                {{ $task->start_date?->format('d M Y') ?? 'Not specified' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">
                                Due Date
                            </p>

                            <p class="mt-1 text-sm font-semibold {{ $task->status !== 'Completed' && $task->due_date->isPast() ? 'text-red-600' : 'text-slate-700' }}">
                                {{ $task->due_date?->format('d M Y') ?? 'N/A' }}

                                @if ($task->status !== 'Completed' && $task->due_date->isPast())
                                    <span class="text-xs">(Overdue)</span>
                                @endif
                            </p>
                        </div>

                    </div>

                </div>

{{-- Edit Task Modal --}}
<div
    id="editTaskModal-{{ $task->id }}"
    class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4"
    data-edit-task-modal
>
    <div class="my-auto w-full max-w-2xl rounded-2xl bg-white shadow-2xl">

        {{-- Modal Header --}}
        <div class="flex items-center justify-between border-b border-slate-100 p-6">

            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    Edit Task
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Update task information and assignment.
                </p>
            </div>

            <button
                type="button"
                data-edit-task-close
                class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form
            action="{{ route('manager.projects.tasks.update', [$project, $task]) }}"
            method="POST"
            class="space-y-5 p-6"
        >
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Task Title *
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ $task->title }}"
                    required
                    maxlength="255"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >
            </div>


            {{-- Description --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="3"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >{{ $task->description }}</textarea>
            </div>


            {{-- Employee --}}
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Assigned Employee *
                </label>

                <select
                    name="employee_id"
                    required
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                >
                    @foreach ($project->employees as $employee)
                        <option
                            value="{{ $employee->id }}"
                            @selected($task->employee_id == $employee->id)
                        >
                            {{ $employee->First_name }}
                            {{ $employee->Last_name }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- Priority and Status --}}
            <div class="grid gap-4 sm:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Priority *
                    </label>

                    <select
                        name="priority"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                    >
                        <option value="Low" @selected($task->priority === 'Low')>Low</option>
                        <option value="Medium" @selected($task->priority === 'Medium')>Medium</option>
                        <option value="High" @selected($task->priority === 'High')>High</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Status *
                    </label>

                    <select
                        name="status"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                    >
                        <option value="Pending" @selected($task->status === 'Pending')>Pending</option>
                        <option value="In Progress" @selected($task->status === 'In Progress')>In Progress</option>
                        <option value="Completed" @selected($task->status === 'Completed')>Completed</option>
                        <option value="Cancelled" @selected($task->status === 'Cancelled')>Cancelled</option>
                    </select>
                </div>

            </div>


            {{-- Dates --}}
            <div class="grid gap-4 sm:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Start Date
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        value="{{ $task->start_date?->format('Y-m-d') }}"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Due Date *
                    </label>

                    <input
                        type="date"
                        name="due_date"
                        value="{{ $task->due_date?->format('Y-m-d') }}"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                    >
                </div>

            </div>


            {{-- Footer --}}
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">

                <button
                    type="button"
                    data-edit-task-close
                    class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>
</div>

            @empty

                <div class="rounded-xl border-2 border-dashed border-slate-200 px-4 py-12 text-center">

                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M9 5h6m-6 4h6m-6 4h6m-9 6h12a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>
                    </div>

                    <p class="text-sm font-semibold text-slate-600">
                        No Tasks Yet
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Create the first task for this project using the form above.
                    </p>
                </div>
            @endforelse

        </div>

    </div>

</div>


@endsection
<script src="{{ asset('build/assets/ManagerJS/manager-Task.js') }}"></script>