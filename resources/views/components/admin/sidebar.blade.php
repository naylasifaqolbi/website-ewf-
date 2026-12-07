
<aside class="flex min-h-screen flex-col border-r border-[#E9E1D8] bg-white
    lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:h-screen lg:w-[260px] lg:overflow-y-auto">

    {{-- BRAND --}}
    <div class="flex h-20 items-center gap-3 border-b border-[#F0EAE4] px-6">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center">
            <img
                src="{{ asset('ewf-logo.png') }}"
                alt="Logo PT Equityworld Futures"
                class="h-11 w-11 object-contain"
            >
        </div>

        <div>
            <h1 class="text-sm font-extrabold tracking-wide text-[#632024]">
                EQUITYWORLD
            </h1>
            <p class="mt-0.5 text-[10px] font-semibold tracking-[0.16em] text-[#9A8980]">
                ADMIN PANEL
            </p>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="flex-1 space-y-7 px-4 py-7">

        {{-- OVERVIEW --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A99B91]">
                Overview
            </p>

            <a href="{{ route('dashboard.admin') }}"
                class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition
                {{ request()->routeIs('dashboard.admin')
                    ? 'bg-[#F7F1EB] text-[#632024]'
                    : 'text-[#756A64] hover:bg-[#FAF7F3] hover:text-[#632024]' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                </svg>

                Dashboard
            </a>
        </div>

        {{-- ADMINISTRATION --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A99B91]">
                Administration
            </p>

            <a href="{{ route('admin.users.index') }}"
                class="mb-1 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition
                {{ request()->routeIs('admin.users.*')
                    ? 'bg-[#F7F1EB] text-[#632024]'
                    : 'text-[#756A64] hover:bg-[#FAF7F3] hover:text-[#632024]' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8zm8 10v-2a4 4 0 00-3-3.87m0-11.13a4 4 0 010 7.75"/>
                </svg>

                User Management
            </a>
        </div>

        {{-- MONITORING & SECURITY --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A99B91]">
                Monitoring & Security
            </p>

            <a href="{{ route('admin.audit-logs.index') }}"
                class="mb-1 flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition
                {{ request()->routeIs('admin.audit-logs.*')
                    ? 'bg-[#F7F1EB] text-[#632024]'
                    : 'text-[#756A64] hover:bg-[#FAF7F3] hover:text-[#632024]' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 12h6m-6 4h6"/>
                </svg>

                Audit Log
            </a>
        </div>

        {{-- ANALYTICS --}}
        <div>
            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-[#A99B91]">
                Analytics
            </p>

            <a href="{{ route('admin.executive-dashboard') }}"
                class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition
                {{ request()->routeIs('admin.executive-dashboard*')
                    ? 'bg-[#F7F1EB] text-[#632024]'
                    : 'text-[#756A64] hover:bg-[#FAF7F3] hover:text-[#632024]' }}">

                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M3 3v18h18M8 16v-4m4 4V6m4 10v-7m4 7v-3"/>
                </svg>

                Executive Dashboard
            </a>
        </div>

    </nav>

    {{-- ADMIN PROFILE --}}
    <div class="border-t border-[#F0EAE4] p-4">
        <div class="flex items-center gap-3 rounded-xl bg-[#FAF7F3] p-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#632024] text-sm font-bold text-white">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold text-[#392D2A]">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-[#96877E]">
                    Administrator
                </p>
            </div>

        </div>
    </div>

</aside>
