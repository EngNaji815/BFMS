<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen">
        @include('layouts.header')

        <main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 px-6 py-8 text-white sm:px-8">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-300">Security</p>
                    <h1 class="mt-2 text-2xl font-semibold sm:text-3xl">Change Password</h1>
                </div>

                <div class="p-6 sm:p-8">
                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="mb-2 block text-sm font-medium text-slate-700">Current Password</label>
                            <div class="relative">
                                <input
                                    id="current_password"
                                    name="current_password"
                                    type="password"
                                    autocomplete="current-password"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 pr-12 text-slate-900 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                    placeholder="Enter your current password"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="current_password"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-slate-700"
                                >
                                    Show
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="new_password" class="mb-2 block text-sm font-medium text-slate-700">New Password</label>
                            <div class="relative">
                                <input
                                    id="new_password"
                                    name="new_password"
                                    type="password"
                                    autocomplete="new-password"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 pr-12 text-slate-900 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                    placeholder="Enter a new password"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="new_password"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-slate-700"
                                >
                                    Show
                                </button>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">Minimum 8 characters. Use a strong, unique password.</p>
                        </div>

                        <div>
                            <label for="new_password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Confirm New Password</label>
                            <div class="relative">
                                <input
                                    id="new_password_confirmation"
                                    name="new_password_confirmation"
                                    type="password"
                                    autocomplete="new-password"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 pr-12 text-slate-900 outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                                    placeholder="Re-enter the new password"
                                >
                                <button
                                    type="button"
                                    data-toggle-password="new_password_confirmation"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-slate-700"
                                >
                                    Show
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:justify-end">
                            <a href="{{ route('profile.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-slate-700"
                            >
                                Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        @include('layouts.footer')
    </div>

    <script src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
