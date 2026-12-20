<div id="projectModal" class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 p-4">
    <div class="my-auto w-full max-w-2xl rounded-2xl bg-white shadow-2xl">

        {{-- Modal Header --}}
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-5">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Create New Project</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Enter the project information below.
                </p>
            </div>

            <button type="button" onclick="closeModal('projectModal')"
                class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">
                ✕
            </button>
        </div>

        <form action="{{ route('projects.store') }}" method="POST" class="max-h-[75vh] space-y-5 overflow-y-auto p-6">
            @csrf

            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-indigo-600">
                    Basic Information
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Code *
                        </label>

                        <input type="text" name="project_code" value="{{ old('project_code') }}"
                            placeholder="e.g. PRJ-001" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('project_code')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Name *
                        </label>

                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter project name"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Location
                        </label>

                        <input type="text" name="location" value="{{ old('location') }}"
                            placeholder="Enter project location"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('location')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Description
                        </label>

                        <textarea name="description" rows="3" placeholder="Describe the project..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('description') }}</textarea>

                        @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            <hr class="border-gray-100">

            {{-- Project Assignment --}}
            <div>
                <h3 class="mb-4 text-sm font-bold uppercase tracking-wide text-indigo-600">
                    Project Assignment
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Customer *
                        </label>

                        <select name="customer_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            <option value="">Select Customer</option>

                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id')==$customer->id)
                                >
                                {{ $customer->First_name }} {{ $customer->Last_name }}
                            </option>
                            @endforeach

                        </select>

                        @error('customer_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Manager *
                        </label>

                        <select name="manager_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            <option value="">Select Manager</option>

                            @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" @selected(old('manager_id')==$manager->id)
                                >
                                {{ $manager->First_name }} {{ $manager->Last_name }}
                            </option>
                            @endforeach

                        </select>

                        @error('manager_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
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

                        <input type="date" name="planned_start_date" value="{{ old('planned_start_date') }}" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('planned_start_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Planned End Date
                        </label>

                        <input type="date" name="planned_end_date" value="{{ old('planned_end_date') }}"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('planned_end_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Estimated Budget
                        </label>

                        <input type="number" name="estimated_budget" value="{{ old('estimated_budget') }}" min="0"
                            step="0.01" placeholder="0.00"
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('estimated_budget')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Project Status *
                        </label>

                        <select name="status" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                            <option value="Pending" @selected(old('status', 'Pending' )=='Pending' )>
                                Pending
                            </option>

                            <option value="In Progress" @selected(old('status')=='In Progress' )>
                                In Progress
                            </option>

                            <option value="Completed" @selected(old('status')=='Completed' )>
                                Completed
                            </option>

                            <option value="On Hold" @selected(old('status')=='On Hold' )>
                                On Hold
                            </option>
                        </select>

                        @error('status')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-gray-100 pt-5 sm:flex-row">

                <button type="button" onclick="closeModal('projectModal')"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    Cancel
                </button>

                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    Create Project
                </button>

            </div>

        </form>
    </div>
</div>