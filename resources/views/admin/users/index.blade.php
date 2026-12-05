
@extends('layouts.public')

@section('title', 'User Management | PT Equityworld Futures')

@section('content')

<main class="min-h-screen bg-linear-to-b from-white via-white to-[#D5B893]/10 font-['DM_Sans']">

    {{-- HEADER --}}
    <section class="relative overflow-hidden bg-linear-to-br from-[#25344F] via-[#25344F] to-[#632024] text-white">
        <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full border border-[#D5B893]/20"></div>
        <div class="pointer-events-none absolute -bottom-20 left-1/3 h-56 w-56 rounded-full bg-[#D5B893]/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-10 lg:px-8 lg:py-12">

            <a href="{{ route('dashboard.admin') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-white/70 transition hover:text-[#D5B893]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Dashboard
            </a>

            <div class="mt-7 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#D5B893]/30 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#D5B893]">
                        <span class="h-2 w-2 rounded-full bg-[#D5B893]"></span>
                        Administrator Area
                    </span>

                    <h1 class="mt-5 font-['Manrope'] text-3xl font-extrabold sm:text-4xl">
                        User Management
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-white/75">
                        Kelola dan pantau seluruh akun pengguna yang terdaftar
                        dalam sistem informasi PT Equityworld Futures.
                    </p>
                </div>

                <div class="rounded-xl border border-white/20 bg-white/10 px-5 py-4 backdrop-blur-sm">
                    <p class="text-xs text-white/60">Total akun ditemukan</p>
                    <p class="mt-1 font-['Manrope'] text-3xl font-extrabold text-[#D5B893]">
                        {{ $users->total() }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="mx-auto max-w-7xl px-5 py-10 lg:px-8">

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- INFORMASI HALAMAN --}}
        <div class="mb-7">
            <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                Administrasi Akun
            </span>

            <h2 class="mt-2 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                Daftar Pengguna
            </h2>

            <p class="mt-2 text-sm text-[#617891]">
                Informasi akun berdasarkan data yang tersimpan dalam database.
            </p>
        </div>

        {{-- SEARCH --}}
        <div class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm sm:p-6">

            <form action="{{ route('admin.users.index') }}" method="GET"
                  class="flex flex-col gap-3 sm:flex-row">

                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#617891]"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                        <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama atau email pengguna..."
                        class="w-full rounded-xl border border-[#D5B893]/60 bg-[#FDFBF8] py-3 pl-12 pr-4 text-sm text-[#25344F] outline-none transition placeholder:text-[#9AA6B2] focus:border-[#632024] focus:ring-2 focus:ring-[#632024]/10"
                    >
                </div>

                <button type="submit"
                    class="rounded-xl bg-[#632024] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#8A3545]">
                    Cari Pengguna
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.users.index') }}"
                       class="rounded-xl border border-[#D5B893] px-6 py-3 text-center text-sm font-bold text-[#632024] transition hover:bg-[#D5B893]/15">
                        Reset
                    </a>
                @endif

            </form>
        </div>

        {{-- USER TABLE --}}
        <div class="mt-7 overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-2 border-b border-[#D5B893]/40 p-6 sm:flex-row sm:items-center">
                <div>
                    <h3 class="font-['Manrope'] text-lg font-extrabold text-[#25344F]">
                        Data Akun Pengguna
                    </h3>
                    <p class="mt-1 text-xs text-[#617891]">
                        Daftar akun Admin, HR, dan Applicant/User.
                    </p>
                </div>

                <span class="w-fit rounded-full bg-[#D5B893]/20 px-4 py-2 text-xs font-bold text-[#632024]">
                    {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                    dari {{ $users->total() }} akun
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">

                    <thead class="bg-[#25344F] text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-6 py-4 font-bold">No.</th>
                            <th class="px-6 py-4 font-bold">Nama Pengguna</th>
                            <th class="px-6 py-4 font-bold">Email</th>
                            <th class="px-6 py-4 font-bold">Role</th>
                            <th class="px-6 py-4 font-bold">Status Akun</th>
                            <th class="px-6 py-4 font-bold">Tanggal Terdaftar</th>
                            <th class="px-6 py-4 font-bold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#D5B893]/30">

                        @forelse($users as $index => $user)
                            <tr class="transition hover:bg-[#D5B893]/10">

                                <td class="px-6 py-4 font-medium text-[#617891]">
                                    {{ $users->firstItem() + $index }}
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-bold text-[#25344F]">
                                        {{ $user->name }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-[#617891]">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($user->id === auth()->id())
                                        <span class="inline-flex rounded-full bg-[#632024]/10 px-3 py-1 text-xs font-bold text-[#632024]">
                                            {{ strtoupper($user->role) }}
                                        </span>
                                    @else
                                        <form action="{{ route('admin.users.role', $user) }}"
                                            method="POST"
                                            class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <select name="role"
                                                class="rounded-lg border border-[#D5B893]/60 bg-white px-3 py-2 text-xs font-semibold text-[#25344F] outline-none focus:border-[#632024]">

                                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>
                                                    Admin
                                                </option>

                                                <option value="hr" {{ $user->role === 'hr' ? 'selected' : '' }}>
                                                    HR
                                                </option>

                                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>
                                                    User
                                                </option>
                                            </select>

                                            <button type="submit"
                                                onclick="return confirm('Apakah kamu yakin ingin mengubah role pengguna ini?')"
                                                class="rounded-lg bg-[#632024] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#8A3545]">
                                                Simpan
                                            </button>
                                        </form>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    @if($user->is_active)
                                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-[#617891]">
                                    {{ $user->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($user->id === auth()->id())
                                        <span class="text-xs text-[#617891]">
                                            Akun sendiri
                                        </span>
                                    @else
                                        <form action="{{ route('admin.users.status', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin mengubah status akun ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="rounded-lg px-3 py-2 text-xs font-bold transition
                                                {{ $user->is_active
                                                    ? 'bg-red-50 text-red-700 hover:bg-red-100'
                                                    : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <p class="font-bold text-[#25344F]">
                                        Pengguna tidak ditemukan
                                    </p>
                                    <p class="mt-2 text-sm text-[#617891]">
                                        Belum ada akun yang sesuai dengan pencarian.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($users->hasPages())
                <div class="border-t border-[#D5B893]/40 px-6 py-5">
                    {{ $users->links() }}
                </div>
            @endif

        </div>

    </section>

</main>

@endsection
