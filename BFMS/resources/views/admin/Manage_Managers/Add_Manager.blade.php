<div id="add-manager-modal" class="fixed inset-0 z-[110] hidden items-center justify-center p-4" aria-hidden="true">

    {{-- Overlay --}}
    <div id="add-manager-overlay" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm">
    </div>

    {{-- Modal --}}
    <div class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">

        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h2 class="text-xl font-bold text-slate-900">
                    Add New Manager
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Create a new manager account and profile.
                </p>
            </div>

            <button type="button" id="close-add-manager-modal"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="Close">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Form --}}
        <form action="{{ route('managers.store') }}" method="POST">
            @csrf

            <div class="max-h-[70vh] overflow-y-auto px-6 py-6">

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- First Name --}}
                    <div>
                        <label for="First_name" class="mb-2 block text-sm font-medium text-slate-700">
                            First Name
                        </label>

                        <input type="text" id="First_name" name="First_name" value="{{ old('First_name') }}" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                            placeholder="Enter first name">
                    </div>

                    {{-- Last Name --}}
                    <div>
                        <label for="Last_name" class="mb-2 block text-sm font-medium text-slate-700">
                            Last Name
                        </label>

                        <input type="text" id="Last_name" name="Last_name" value="{{ old('Last_name') }}" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                            placeholder="Enter last name">
                    </div>

                    {{-- Email --}}
                    <div class="sm:col-span-2">
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                            Email Address
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                            placeholder="manager@example.com">
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
                            Password
                        </label>

                        <input type="password" id="password" name="password" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                            placeholder="Minimum 8 characters">
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">
                            Confirm Password
                        </label>

                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                            placeholder="Repeat password">
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="mb-2 block text-sm font-medium text-slate-700">
                            Phone
                        </label>

                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                            placeholder="Enter phone number">
                    </div>

                    {{-- Birth Date --}}
                    <div>
                        <label for="birth_date" class="mb-2 block text-sm font-medium text-slate-700">
                            Birth Date
                        </label>

                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
                    </div>

                    {{-- Address --}}
                    <div class="sm:col-span-2">
                        <label for="address" class="mb-2 block text-sm font-medium text-slate-700">
                            Address
                        </label>

                        <textarea id="address" name="address" rows="3"
                            class="w-full resize-none rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"
                            placeholder="Enter address">{{ old('address') }}</textarea>
                    </div>

                </div>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4">

                <button type="button" id="cancel-add-manager"
                    class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Cancel
                </button>

                <button type="submit"
                    class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Create Manager
                </button>

            </div>
        </form>
    </div>
</div>