
<div
    id="deleteProjectModal-{{ $project->id }}"
    class="modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
>
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

        {{-- Header --}}
        <div class="mb-5 flex items-center justify-between">

            <h2 class="text-lg font-bold text-gray-800">
                Delete Project
            </h2>

            <button
                type="button"
                data-close-modal="deleteProjectModal-{{ $project->id }}"
                class="text-2xl text-gray-400 transition hover:text-gray-700"
            >
                &times;
            </button>

        </div>

        {{-- Warning Icon --}}
        <div class="mb-4 flex justify-center">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-red-100">
                <svg
                    class="h-8 w-8 text-red-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 9v4m0 4h.01M10.29 3.86l-8.1 14.03A2 2 0 003.93 21h16.14a2 2 0 001.74-3.11l-8.1-14.03a2 2 0 00-3.42 0z"
                    />
                </svg>
            </div>
        </div>

        {{-- Message --}}
        <div class="mb-6 text-center">

            <h3 class="text-lg font-semibold text-gray-800">
                Are you sure?
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                You are about to delete the project:
            </p>

            <p class="mt-2 font-semibold text-gray-800">
                {{ $project->name }}
            </p>

            <p class="mt-3 text-sm text-red-600">
                This action cannot be undone.
            </p>

        </div>

        {{-- Actions --}}
        <form
            action="{{ route('projects.destroy', $project->id) }}"
            method="POST"
            data-confirm-delete
        >
            @csrf
            @method('DELETE')

            <div class="flex justify-end gap-3">

                <button
                    type="button"
                    data-close-modal="deleteProjectModal-{{ $project->id }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-100"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700"
                >
                    Delete Project
                </button>

            </div>

        </form>

    </div>
</div>
