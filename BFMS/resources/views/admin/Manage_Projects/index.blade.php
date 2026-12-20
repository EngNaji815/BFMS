@extends('layouts.Admin-Master')

@section('content')

<div
    id="projectsPage"
    class="min-h-screen bg-gray-50 p-6"
    @if($errors->any() && old('_form') === 'create')
        data-validation-modal="projectModal"
    @elseif($errors->any() && old('_form') === 'edit' && old('_project_id'))
        data-validation-modal="editProjectModal-{{ old('_project_id') }}"
    @endif
>

    {{-- Page Header --}}
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Project Management
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage projects, customers and project managers.
            </p>
        </div>

        <button
            type="button"
            data-open-modal="projectModal"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
        >
            <span class="text-lg">+</span>
            Add New Project
        </button>

    </div>


    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif


    {{-- Statistics --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Total Projects
            </p>

            <h2 class="mt-2 text-3xl font-bold text-gray-800">
                {{ $projects->total() }}
            </h2>
        </div>


        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Pending Projects
            </p>

            <h2 class="mt-2 text-3xl font-bold text-amber-600">
                {{ \App\Models\Project::where('status', 'Pending')->count() }}
            </h2>
        </div>


        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Completed Projects
            </p>

            <h2 class="mt-2 text-3xl font-bold text-green-600">
                {{ \App\Models\Project::where('status', 'Completed')->count() }}
            </h2>
        </div>

    </div>


    {{-- Projects Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-6 py-5">

            <h2 class="text-lg font-semibold text-gray-800">
                All Projects
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Overview of all registered projects.
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase text-gray-500">

                    <tr>
                        <th class="px-6 py-4">Project</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Project Manager</th>
                        <th class="px-6 py-4">Start Date</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Budget</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($projects as $project)

                        <tr class="transition hover:bg-gray-50">

                            {{-- Project --}}
                            <td class="px-6 py-4">

                                <div class="font-semibold text-gray-800">
                                    {{ $project->name }}
                                </div>

                                <div class="mt-1 text-xs text-gray-500">
                                    {{ $project->project_code }}
                                </div>

                            </td>


                            {{-- Customer --}}
                            <td class="px-6 py-4 text-gray-600">

                                {{ $project->customer->First_name }}
                                {{ $project->customer->Last_name }}

                            </td>


                            {{-- Manager --}}
                            <td class="px-6 py-4 text-gray-600">

                                {{ $project->manager->First_name }}
                                {{ $project->manager->Last_name }}

                            </td>


                            {{-- Start Date --}}
                            <td class="px-6 py-4 text-gray-600">

                                {{ $project->planned_start_date?->format('d M Y') ?? '—' }}

                            </td>


                            {{-- Status --}}
                            <td class="px-6 py-4">

                                @php
                                    $statusStyles = [
                                        'Pending' => 'bg-amber-100 text-amber-700',
                                        'In Progress' => 'bg-blue-100 text-blue-700',
                                        'Completed' => 'bg-green-100 text-green-700',
                                        'On Hold' => 'bg-gray-100 text-gray-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$project->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $project->status }}
                                </span>

                            </td>


                            {{-- Budget --}}
                            <td class="px-6 py-4 text-gray-600">

                                {{ $project->estimated_budget !== null
                                    ? number_format((float) $project->estimated_budget, 2)
                                    : '—' }}

                            </td>


                            {{-- Actions --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-2">

                                    {{-- Edit --}}
                                    <button
                                        type="button"
                                        data-open-modal="editProjectModal-{{ $project->id }}"
                                        class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-100"
                                    >
                                        Edit
                                    </button>


                                    {{-- Delete --}}
                                    <button
                                        type="button"
                                        data-open-modal="deleteProjectModal-{{ $project->id }}"
                                        class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100"
                                    >
                                        Delete
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="px-6 py-12 text-center">

                                <p class="font-semibold text-gray-600">
                                    No projects found
                                </p>

                                <p class="mt-1 text-sm text-gray-400">
                                    Start by creating your first project.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        <div class="border-t border-gray-200 px-6 py-4">
            {{ $projects->links() }}
        </div>

    </div>

</div>

@include('admin.Manage_Projects.Add_Project')

@foreach($projects as $project)

    @include('admin.Manage_Projects.Edite_Project', [
        'project' => $project,
        'customers' => $customers,
        'managers' => $managers
    ])

    @include('admin.Manage_Projects.Delete_Project', [
        'project' => $project
    ])


@endforeach
    <script src="{{ asset('build/assets/AdminScrpt_Proj.js') }}"></script>
@endsection