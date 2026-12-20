<div id="delete-customer-modal"
    class="fixed inset-0 z-[110] hidden items-center justify-center p-4"
    aria-hidden="true">

    <div id="delete-customer-overlay"
        class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="p-6">
            <div class="mb-5 flex size-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v4m0 4h.01M4.93 19h14.14c1.54 0 2.5-1.67 1.73-3L13.73 4a2 2 0 00-3.46 0L3.2 16c-.77 1.33.19 3 1.73 3z"/>
                </svg>
            </div>

            <h2 class="text-lg font-bold text-slate-900">Delete Customer</h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Are you sure you want to delete
                <span id="delete-customer-name" class="font-semibold text-slate-800"></span>?
                This action cannot be undone.
            </p>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4">
            <button type="button"
                id="cancel-delete-customer"
                class="rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-white">
                Cancel
            </button>

            <form id="delete-customer-form" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit"
                    class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    Delete Customer
                </button>
            </form>
        </div>
    </div>
</div>
