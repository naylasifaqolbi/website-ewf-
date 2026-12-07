
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard | PT Equityworld Futures')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F7F1EB] font-sans text-[#292323] antialiased">

    <div class="min-h-screen">

        {{-- SIDEBAR --}}
        @include('components.admin.sidebar')

        {{-- MAIN AREA --}}
        <div class="min-w-0 lg:ml-[260px]">

            {{-- TOPBAR --}}
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-[#E9E1D8] bg-white/95 px-5 backdrop-blur-md sm:px-8">

                <div>
                    <p class="text-xs font-medium text-[#9A8980]">
                        PT Equityworld Futures
                    </p>
                    <h2 class="mt-1 text-sm font-bold text-[#392D2A]">
                        @yield('page-heading', 'Administration')
                    </h2>
                </div>

                <div class="flex items-center gap-3">

                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-bold text-[#392D2A]">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-[#96877E]">
                            Administrator
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#632024] text-sm font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="ml-1 inline-flex items-center gap-2 rounded-lg border border-[#E9E1D8] px-3 py-2 text-xs font-semibold text-[#632024] transition hover:bg-[#F7F1EB]">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>

                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>

                </div>

            </header>

            {{-- PAGE CONTENT --}}
            <main class="min-w-0 p-5 sm:p-8">
                @yield('content')
            </main>

            {{-- FOOTER ADMIN --}}
            <footer class="border-t border-[#E9E1D8] bg-white px-5 py-4 sm:px-8">
                <p class="text-xs text-[#96877E]">
                    © {{ date('Y') }} PT Equityworld Futures. Administration Panel.
                </p>
            </footer>

        </div>

    </div>

</body>
</html>
