<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="min-h-screen">
        @include('layouts.header')

        <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 px-6 py-8 text-white sm:px-8">
                    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="flex h-16 w-16 items-center justify-center rounded-full border border-white/20 bg-white/10 text-xl font-semibold text-white">
                                {{ strtoupper(substr($profile['email'], 0, 1)) }}
                            </div>

                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-slate-300">Account</p>
                                <h1 class="mt-2 text-2xl font-semibold sm:text-3xl">{{ $profile['full_name'] }}</h1>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-300">Role</p>
                            <p class="mt-2 text-lg font-semibold text-white">{{ $profile['role'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-6 p-6 sm:p-8 xl:grid-cols-[1.4fr_0.8fr]">
                    <section class="space-y-6">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Personal Information</h2>
                            <p class="mt-1 text-sm text-slate-500">Details associated with your current account.</p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            @if($profile['first_name'] || $profile['last_name'])
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-500">First Name</p>
                                    <p class="mt-2 text-base font-medium text-slate-900">{{ $profile['first_name'] ?? 'N/A' }}</p>
                                </div>

                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-500">Last Name</p>
                                    <p class="mt-2 text-base font-medium text-slate-900">{{ $profile['last_name'] ?? 'N/A' }}</p>
                                </div>
                            @endif

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-500">Email</p>
                                <p class="mt-2 text-base font-medium text-slate-900">{{ $profile['email'] }}</p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-500">Account Type</p>
                                <p class="mt-2 text-base font-medium text-slate-900">{{ $profile['role'] }}</p>
                            </div>

                            @if($profile['specialization'])
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 md:col-span-2">
                                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-500">Specialization</p>
                                    <p class="mt-2 text-base font-medium text-slate-900">{{ $profile['specialization'] }}</p>
                                </div>
                            @endif

                            @if($profile['phone'])
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-500">Phone</p>
                                    <p class="mt-2 text-base font-medium text-slate-900">{{ $profile['phone'] }}</p>
                                </div>
                            @endif

                            @if($profile['address'])
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 {{ !$profile['phone'] ? 'md:col-span-2' : '' }}">
                                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-slate-500">Address</p>
                                    <p class="mt-2 text-base font-medium text-slate-900">{{ $profile['address'] }}</p>
                                </div>
                            @endif
                        </div>
                    </section>

                    <aside class="space-y-6">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Account Actions</h2>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-sm font-medium text-slate-700">Password management</p>
                            <p class="mt-2 text-sm text-slate-500">Update your current account password.</p>
                            <a
                                href="{{ route('profile.password.edit') }}"
                                class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-slate-700"
                            >
                                Change Password
                            </a>
                        </div>

                        <div class="rounded-2xl border border-red-200 bg-red-50 p-4">
                            <p class="text-sm font-medium text-red-700">Sign out</p>
                            <p class="mt-2 text-sm text-red-600">Close the current session securely.</p>

                            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-red-500"
                                >
                                    Logout
                                </button>
                            </form>
                        </div>
                    </aside>
                </div>
            </div>
        </main>

        @include('layouts.footer')
    </div>
</body>
</html>
