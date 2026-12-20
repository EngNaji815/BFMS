<div
    id="editProjectModal-{{ $project->id }}"
    class="modal-backdrop fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4"
>
    <div class="my-auto w-full max-w-2xl rounded-2xl bg-white shadow-2xl">

        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Edit Project</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Update project information.
                </p>
            </div>

      <button
    type="button"
    data-close-modal="editProjectModal-{{ $project->id }}"
    class="rounded-lg p-2 text-gray-400 hover:bg-gray-100"
>
    ✕
</button>
        </div>

        <form
            action="{{ route('projects.update', $project->id) }}"
            method="POST"
            class="max-h-[75vh] space-y-5 overflow-y-auto p-6"
        >
            @csrf
            <input type="hidden" name="_form" value="edit">
<input type="hidden" name="_project_id" value="{{ $project->id }}">
            @method('PUT')

            {{-- Basic Information --}}
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-indigo-600">
                    Basic Information
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Code *
                        </label>

                        <input
                            type="text"
                            name="project_code"
                            value="{{ $project->project_code }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Name *
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ $project->name }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Location
                        </label>

                        <input
                            type="text"
                            name="location"
                            value="{{ $project->location }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="3"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500"
                        >{{ $project->description }}</textarea>
                    </div>

                </div>
            </div>

            <hr class="border-gray-100">

            {{-- Assignment --}}
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-indigo-600">
                    Project Assignment
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Customer *
                        </label>

                        <select
                            name="customer_id"
                            required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm"
                        >
                            @foreach($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    @selected($project->customer_id == $customer->id)
                                >
                                    {{ $customer->First_name }} {{ $customer->Last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Manager *
                        </label>

                        <select
                            name="manager_id"
                            required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm"
                        >
                            @foreach($managers as $manager)
                                <option
                                    value="{{ $manager->id }}"
                                    @selected($project->manager_id == $manager->id)
                                >
                                    {{ $manager->First_name }} {{ $manager->Last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            <hr class="border-gray-100">

            {{-- Timeline and Budget --}}
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-indigo-600">
                    Timeline & Budget
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Planned Start Date *
                        </label>

                        <input
                            type="date"
                            name="planned_start_date"
                            value="{{ $project->planned_start_date->format('Y-m-d') }}"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Planned End Date
                        </label>

                        <input
                            type="date"
                            name="planned_end_date"
                            value="{{ $project->planned_end_date?->format('Y-m-d') }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Estimated Budget
                        </label>

                        <input
                            type="number"
                            name="estimated_budget"
                            value="{{ $project->estimated_budget }}"
                            min="0"
                            step="0.01"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Status *
                        </label>

                        <select
                            name="status"
                            required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm"
                        >
                            @foreach(['Pending', 'In Progress', 'Completed', 'On Hold'] as $status)
                                <option
                                    value="{{ $status }}"
                                    @selected($project->status == $status)
                                >
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            {{-- Footer --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">
        <button
    type="button"
    data-close-modal="editProjectModal-{{ $project->id }}"
    class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50"
>
    Cancel
</button>

                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-700"
                >
                    Save Changes
                </button>

            </div>

        </form>
    </div>
</div>
