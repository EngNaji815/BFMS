<aside
    id="sidebar"
    class="
        fixed inset-y-0 left-0 z-50
        flex w-64 -translate-x-full flex-col
        bg-slate-950 text-slate-300
        transition-transform duration-300 ease-in-out
        lg:translate-x-0
    ">
    <div class="flex h-20 shrink-0 items-center justify-between border-b border-slate-800 px-5">
        <a
            href="{{ route(auth()->user()->role . '.dashboard') }}"
            class="flex min-w-0 items-center"
        >
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-500 font-bold text-slate-950"
            >
                SC
            </div>

            <div class="ml-3 min-w-0">
                <h1 class="text-sm font-bold tracking-wide text-white">
                    SCMS
                </h1>

                <p class="truncate text-xs text-slate-500">
                    Construction Management
                </p>
            </div>

        </a>


        {{-- Mobile Close Button --}}
        <button
            id="sidebar-close"
            type="button"
            class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-800 hover:text-white lg:hidden"
            aria-label="Close sidebar"
        >

            <svg
                class="h-5 w-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"
                />
            </svg>

        </button>

    </div>


    {{-- User Information --}}
    <div class="shrink-0 border-b border-slate-800 px-5 py-5">

        <div class="flex items-center gap-3">

            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-800 text-sm font-semibold text-amber-400"
            >
                {{ strtoupper(substr(auth()->user()->email, 0, 1)) }}
            </div>

            <div class="min-w-0">

                <p class="truncate text-sm font-medium text-white">
                    {{ auth()->user()->employee?->name ?? auth()->user()->email }}
                </p>

                <p class="mt-0.5 truncate text-xs capitalize text-slate-500">
                    {{ auth()->user()->role }}
                </p>

            </div>

        </div>

    </div>



    <div class="shrink-0 border-t border-slate-800 p-3">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-400 transition hover:bg-red-500/10 hover:text-red-400"
            >

                <svg
                    class="h-5 w-5 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H5a3 3 0 01-3-3V7a3 3 0 013-3h5a3 3 0 013 3v1"
                    />
                </svg>

                <span>Logout</span>

            </button>

        </form>

    </div>

</aside>