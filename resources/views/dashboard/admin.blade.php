
@extends('layouts.admin')

@section('title', 'Dashboard Admin | PT Equityworld Futures')
@section('page-heading', 'Dashboard Overview')

@section('content')

<div class="min-h-screen bg-linear-to-b from-white via-white to-[#D5B893]/10 font-['DM_Sans']">

    {{-- HEADER DASHBOARD --}}
    <section class="relative isolate overflow-hidden bg-linear-to-br from-[#25344F] via-[#25344F] to-[#632024] text-white">

        <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full border border-[#D5B893]/20"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-[#D5B893]/10 blur-3xl"></div>

        <div class="relative px-6 py-10 sm:px-8 lg:py-12">

            <span class="inline-flex items-center gap-2 rounded-full border border-[#D5B893]/30 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-[#D5B893]">
                <span class="h-2 w-2 rounded-full bg-[#D5B893]"></span>
                Administrator Area
            </span>

            <h1 class="mt-5 font-['Manrope'] text-3xl font-extrabold sm:text-4xl lg:text-5xl">
                Dashboard Admin
            </h1>

            <p class="mt-4 max-w-2xl text-sm leading-7 text-white/80 sm:text-base">
                Pusat pengelolaan akses, administrasi akun, keamanan,
                dan pemantauan aktivitas sistem informasi PT Equityworld Futures.
            </p>

        </div>

    </section>


    {{-- KONTEN DASHBOARD --}}
    <section class="space-y-10 px-5 py-10 sm:px-8">

        {{-- RINGKASAN SISTEM --}}
        <div>

            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                    Ringkasan Sistem
                </span>

                <h2 class="mt-2 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                    Informasi Administrasi
                </h2>

                <p class="mt-2 text-sm text-[#617891]">
                    Gambaran umum kondisi akun dan aktivitas operasional sistem.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL PENGGUNA --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-[#617891]">
                        Total Pengguna
                    </p>

                    <h3 class="mt-4 font-['Manrope'] text-3xl font-extrabold text-[#25344F]">
                        {{ $totalUsers }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">
                        Seluruh akun terdaftar
                    </p>
                </article>

                {{-- PENGGUNA AKTIF --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-[#617891]">
                        Pengguna Aktif
                    </p>

                    <h3 class="mt-4 font-['Manrope'] text-3xl font-extrabold text-[#25344F]">
                        {{ $activeUsers }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">
                        Akun yang dapat mengakses sistem
                    </p>
                </article>

                {{-- TOTAL PENGAJUAN --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-[#617891]">
                        Total Pengajuan
                    </p>

                    <h3 class="mt-4 font-['Manrope'] text-3xl font-extrabold text-[#25344F]">
                        {{ $totalApplications }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">
                        Magang dan pekerjaan
                    </p>
                </article>

                {{-- LOWONGAN AKTIF --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-[#617891]">
                        Lowongan Aktif
                    </p>

                    <h3 class="mt-4 font-['Manrope'] text-3xl font-extrabold text-[#25344F]">
                        {{ $activeVacancies }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">
                        Lowongan yang tersedia
                    </p>
                </article>

            </div>

        </div>


        {{-- AKTIVITAS SISTEM --}}
        <div class="overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-4 border-b border-[#D5B893]/40 p-6 sm:flex-row sm:items-center">

                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                        System Activity
                    </span>

                    <h2 class="mt-2 font-['Manrope'] text-xl font-extrabold text-[#25344F]">
                        Aktivitas Sistem Terbaru
                    </h2>

                    <p class="mt-2 text-sm text-[#617891]">
                        Lima aktivitas terbaru yang tercatat dalam sistem.
                    </p>
                </div>

                <a href="{{ route('admin.audit-logs.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-[#D5B893] px-5 py-3 text-sm font-bold text-[#632024] transition hover:bg-[#F7F1EB]">
                    Lihat Semua Aktivitas
                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full min-w-[650px] text-left text-sm">

                    <thead class="bg-[#25344F] text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-6 py-4">Pengguna</th>
                            <th class="px-6 py-4">Aktivitas</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#D5B893]/30">

                        @forelse ($latestActivities as $activity)

                            <tr class="transition hover:bg-[#D5B893]/10">

                                {{-- PENGGUNA --}}
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#25344F]">
                                        {{ $activity->user?->name ?? 'Pengguna tidak diketahui' }}
                                    </p>

                                    <p class="mt-1 text-xs text-[#617891]">
                                        @switch($activity->user?->role)
                                            @case('admin')
                                                Administrator
                                                @break

                                            @case('hr')
                                                Human Resource
                                                @break

                                            @case('user')
                                                Applicant
                                                @break

                                            @default
                                                Pengguna tidak tersedia
                                        @endswitch
                                    </p>
                                </td>

                                {{-- AKTIVITAS --}}
                                <td class="px-6 py-4 text-[#617891]">
                                    @switch($activity->action)
                                        @case('login')
                                            Login ke sistem
                                            @break

                                        @case('logout')
                                            Logout dari sistem
                                            @break

                                        @case('login_failed')
                                            Percobaan login gagal
                                            @break

                                        @case('activate_account')
                                            Aktivasi akun
                                            @break

                                        @case('deactivate_account')
                                            Menonaktifkan akun
                                            @break

                                        @case('update_role')
                                            Perubahan role pengguna
                                            @break

                                        @default
                                            {{ $activity->description }}
                                    @endswitch
                                </td>

                                {{-- WAKTU --}}
                                <td class="whitespace-nowrap px-6 py-4 text-[#617891]">
                                    {{ $activity->created_at?->format('d M Y, H.i') ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">
                                    @if ($activity->action === 'login_failed')
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                            Gagal
                                        </span>
                                    @else
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                            Tercatat
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-[#617891]">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- MONITORING KEAMANAN --}}
        <section>

            <div class="mb-6">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                    Security Monitoring
                </span>

                <h2 class="mt-2 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                    Monitoring Keamanan
                </h2>

                <p class="mt-2 text-sm text-[#617891]">
                    Ringkasan aktivitas keamanan yang tercatat hari ini.
                </p>
            </div>

            <div class="grid gap-5 md:grid-cols-2">

                {{-- LOGIN GAGAL --}}
                <article class="rounded-2xl border border-red-100 bg-white p-6 shadow-sm">

                    <p class="text-sm font-semibold text-red-700">
                        Percobaan Login Gagal
                    </p>

                    <div class="mt-3 flex items-end justify-between">
                        <span class="font-['Manrope'] text-4xl font-extrabold text-red-800">
                            {{ $failedLoginsToday }}
                        </span>

                        <span class="text-xs text-red-700">
                            Hari ini
                        </span>
                    </div>

                    <p class="mt-2 text-xs text-[#617891]">
                        Jumlah percobaan login yang gagal.
                    </p>

                </article>


                {{-- PERUBAHAN AKUN --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

                    <p class="text-sm font-semibold text-[#6F4D38]">
                        Perubahan Akun dan Role
                    </p>

                    <div class="mt-3 flex items-end justify-between">
                        <span class="font-['Manrope'] text-4xl font-extrabold text-[#25344F]">
                            {{ $accountChangesToday }}
                        </span>

                        <span class="text-xs text-[#617891]">
                            Hari ini
                        </span>
                    </div>

                    <p class="mt-2 text-xs text-[#617891]">
                        Aktivasi, penonaktifan, dan perubahan role akun.
                    </p>

                </article>

            </div>


            {{-- INFORMASI KEAMANAN --}}
            <div class="mt-5 rounded-xl border p-5
                {{ $failedLoginsToday > 0
                    ? 'border-red-200 bg-red-50'
                    : 'border-emerald-100 bg-emerald-50' }}">

                @if ($failedLoginsToday > 0)

                    <p class="text-sm font-semibold text-red-800">
                        Terdapat percobaan login gagal hari ini.
                    </p>

                    <p class="mt-1 text-sm text-red-700">
                        Periksa riwayat Audit Log untuk mengetahui detail aktivitas tersebut.
                    </p>

                @else

                    <p class="text-sm font-semibold text-emerald-800">
                        Tidak ada percobaan login gagal yang tercatat hari ini.
                    </p>

                    <p class="mt-1 text-sm text-emerald-700">
                        Aktivitas keamanan tetap dapat dipantau melalui halaman Audit Log.
                    </p>

                @endif

                <a href="{{ route('admin.audit-logs.index') }}"
                   class="mt-3 inline-flex text-sm font-bold text-[#632024] underline underline-offset-4">
                    Buka Audit Log
                </a>

            </div>

        </section>

    </section>

</div>

@endsection
