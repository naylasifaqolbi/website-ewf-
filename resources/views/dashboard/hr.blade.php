
@extends('layouts.public')

@section('title', 'Dashboard HR | PT Equityworld Futures')

@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Review',
        'in_selection' => 'Dalam Seleksi',
        'accepted' => 'Diterima',
        'rejected' => 'Tidak Diterima',
        'completed' => 'Selesai',
    ];

    $statusClasses = [
        'pending' => 'border-[#D5B893]/60 bg-[#D5B893]/20 text-[#6F4D38]',
        'in_selection' => 'border-[#617891]/30 bg-[#617891]/15 text-[#25344F]',
        'accepted' => 'border-green-200 bg-green-50 text-green-700',
        'rejected' => 'border-red-200 bg-red-50 text-red-700',
        'completed' => 'border-blue-200 bg-blue-50 text-blue-700',
    ];
@endphp

<main class="min-h-screen bg-linear-to-b from-white via-white to-[#D5B893]/10 font-['DM_Sans']">

    {{-- HEADER DASHBOARD --}}
    <section class="relative isolate overflow-hidden bg-linear-to-br from-[#25344F] via-[#25344F] to-[#632024] text-white">

        <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full border border-[#D5B893]/20"></div>
        <div class="pointer-events-none absolute -right-4 -top-8 h-48 w-48 rounded-full border border-[#D5B893]/15"></div>
        <div class="pointer-events-none absolute -bottom-32 left-1/3 h-64 w-64 rounded-full bg-[#D5B893]/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-10 lg:px-8 lg:py-14">
            <div class="flex flex-col justify-between gap-8 sm:flex-row sm:items-center">

                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-[#D5B893]/40 bg-white/10 px-4 py-2">
                        <span class="h-2 w-2 rounded-full bg-[#D5B893]"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#D5B893]">
                            Human Resources Area
                        </span>
                    </div>

                    <h1 class="mt-5 font-['Manrope'] text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                        Dashboard HR
                    </h1>

                    <p class="mt-4 max-w-2xl text-sm leading-7 text-white/80 sm:text-base">
                        Pusat pengelolaan lowongan, data pengajuan,
                        proses seleksi, dan laporan penerimaan calon
                        karyawan maupun peserta magang PT Equityworld Futures.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="rounded-xl border border-white/20 bg-white/10 px-5 py-3 backdrop-blur-sm">
                        <p class="text-xs text-white/65">Akses pengguna</p>
                        <p class="mt-1 font-bold text-[#D5B893]">Human Resources</p>
                    </div>

                    {{-- LOGOUT --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#D5B893] px-6 py-3 text-sm font-bold text-[#25344F] shadow-sm transition hover:bg-white">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>

                            Keluar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="mx-auto max-w-7xl px-5 py-10 lg:px-8 lg:py-12">

        {{-- SAMBUTAN --}}
        <div class="relative overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm sm:p-8">
            <div class="pointer-events-none absolute -right-4 -top-8 h-40 w-40 rounded-full bg-[#D5B893]/20"></div>
            <div class="pointer-events-none absolute right-16 top-12 h-20 w-20 rounded-full border border-[#D5B893]/40"></div>

            <div class="relative flex flex-col justify-between gap-5 md:flex-row md:items-center">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                        Human Resources
                    </span>

                    <h2 class="mt-3 font-['Manrope'] text-2xl font-extrabold text-[#25344F] sm:text-3xl">
                        Selamat Datang, {{ $username ?? 'HR' }}!
                    </h2>

                    <p class="mt-3 max-w-2xl text-sm leading-7 text-[#617891]">
                        Selamat bekerja. Melalui dashboard ini, Anda dapat
                        mengelola kebutuhan lowongan, memantau seluruh pengajuan,
                        melakukan proses seleksi, serta melihat laporan
                        penerimaan calon karyawan dan peserta magang.
                    </p>
                </div>

                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-[#25344F] text-[#D5B893] shadow-sm">
                    <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                            d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8zm8 10v-2a4 4 0 00-3-3.87m0-11.13a4 4 0 010 7.75"/>
                    </svg>
                </div>
            </div>

            <div class="relative mt-6 flex flex-wrap gap-3">
                <span class="inline-flex items-center rounded-full border border-[#632024]/15 bg-[#632024]/10 px-4 py-2 text-xs font-bold text-[#632024]">
                    Role: HR
                </span>

                <span class="inline-flex items-center rounded-full border border-[#D5B893]/50 bg-[#D5B893]/20 px-4 py-2 text-xs font-bold text-[#6F4D38]">
                    Pengelolaan Rekrutmen
                </span>
            </div>
        </div>

        {{-- RINGKASAN DATA --}}
        <div class="mt-10">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                        Ringkasan
                    </span>

                    <h2 class="mt-2 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                        Informasi Rekrutmen
                    </h2>

                    <p class="mt-2 text-sm text-[#617891]">
                        Gambaran umum data penerimaan dan pendaftaran berdasarkan database.
                    </p>
                </div>

                <span class="text-xs text-[#617891]">
                    Data aktual database
                </span>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- TOTAL PENGAJUAN --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D5B893]/25 text-[#25344F]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <span class="rounded-full bg-[#D5B893]/25 px-3 py-1 text-xs font-bold text-[#6F4D38]">
                            Keseluruhan
                        </span>
                    </div>

                    <p class="mt-5 text-sm font-medium text-[#617891]">
                        Total Pengajuan
                    </p>

                    <h3 class="mt-1 font-['Manrope'] text-3xl font-extrabold text-[#25344F]">
                        {{ number_format($totalApplications ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-2 text-xs text-[#617891]">
                        Seluruh pengajuan yang masuk
                    </p>
                </article>

                {{-- PELAMAR KERJA --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#617891]/15 text-[#25344F]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8zm8 10v-2a4 4 0 00-3-3.87m0-11.13a4 4 0 010 7.75"/>
                            </svg>
                        </div>

                        <span class="rounded-full bg-[#617891]/15 px-3 py-1 text-xs font-bold text-[#25344F]">
                            Pekerjaan
                        </span>
                    </div>

                    <p class="mt-5 text-sm font-medium text-[#617891]">
                        Pelamar Kerja
                    </p>

                    <h3 class="mt-1 font-['Manrope'] text-3xl font-extrabold text-[#25344F]">
                        {{ number_format($totalJobApplicants ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-2 text-xs text-[#617891]">
                        Total pengajuan lamaran pekerjaan
                    </p>
                </article>

                {{-- PENDAFTAR MAGANG --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#6F4D38]/10 text-[#6F4D38]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.42A12 12 0 0118 16.5c-3.3 2-8.7 2-12 0a12 12 0 01-.16-5.92L12 14zm-7 1v4"/>
                            </svg>
                        </div>

                        <span class="rounded-full bg-[#6F4D38]/10 px-3 py-1 text-xs font-bold text-[#6F4D38]">
                            Magang
                        </span>
                    </div>

                    <p class="mt-5 text-sm font-medium text-[#617891]">
                        Pendaftar Magang
                    </p>

                    <h3 class="mt-1 font-['Manrope'] text-3xl font-extrabold text-[#25344F]">
                        {{ number_format($totalInternshipApplicants ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-2 text-xs text-[#617891]">
                        SMA/SMK dan mahasiswa
                    </p>
                </article>

                {{-- DOKUMEN BELUM DIVERIFIKASI --}}
                <article class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#632024]/10 text-[#632024]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 12l2 2 4-4m5-3v12a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2z"/>
                            </svg>
                        </div>

                        <span class="rounded-full bg-[#632024]/10 px-3 py-1 text-xs font-bold text-[#632024]">
                            Perlu Ditinjau
                        </span>
                    </div>

                    <p class="mt-5 text-sm font-medium text-[#617891]">
                        Dokumen Belum Diverifikasi
                    </p>

                    <h3 class="mt-1 font-['Manrope'] text-3xl font-extrabold text-[#25344F]">
                        {{ number_format($unverifiedDocuments ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-2 text-xs text-[#617891]">
                        Dokumen yang belum diperiksa
                    </p>
                </article>

            </div>
        </div>

        {{-- STATUS SELEKSI --}}
        <div class="mt-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                    Pemantauan
                </span>

                <h2 class="mt-2 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                    Tahapan Seleksi Pelamar
                </h2>

                <p class="mt-2 text-sm text-[#617891]">
                    Ringkasan perkembangan proses penerimaan calon karyawan dan peserta magang.
                </p>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">

                {{-- PENDING --}}
                <div class="rounded-xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <div class="h-2 w-10 rounded-full bg-[#D5B893]"></div>

                    <p class="mt-4 text-sm text-[#617891]">Menunggu Review</p>

                    <h3 class="mt-1 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                        {{ number_format($pendingApplications ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">Pending</p>
                </div>

                {{-- IN SELECTION --}}
                <div class="rounded-xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <div class="h-2 w-10 rounded-full bg-[#6F4D38]"></div>

                    <p class="mt-4 text-sm text-[#617891]">Dalam Proses Seleksi</p>

                    <h3 class="mt-1 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                        {{ number_format($inSelectionApplications ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">In Selection</p>
                </div>

                {{-- ACCEPTED --}}
                <div class="rounded-xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <div class="h-2 w-10 rounded-full bg-green-600"></div>

                    <p class="mt-4 text-sm text-[#617891]">Diterima</p>

                    <h3 class="mt-1 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                        {{ number_format($acceptedApplications ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">Accepted</p>
                </div>

                {{-- REJECTED --}}
                <div class="rounded-xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <div class="h-2 w-10 rounded-full bg-[#632024]"></div>

                    <p class="mt-4 text-sm text-[#617891]">Tidak Diterima</p>

                    <h3 class="mt-1 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                        {{ number_format($rejectedApplications ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">Rejected</p>
                </div>

                {{-- COMPLETED --}}
                <div class="rounded-xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                    <div class="h-2 w-10 rounded-full bg-[#617891]"></div>

                    <p class="mt-4 text-sm text-[#617891]">Selesai</p>

                    <h3 class="mt-1 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                        {{ number_format($completedApplications ?? 0, 0, ',', '.') }}
                    </h3>

                    <p class="mt-1 text-xs text-[#617891]">Completed</p>
                </div>

            </div>
        </div>

        {{-- MENU UTAMA HR --}}
        <div class="mt-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                    Menu Utama
                </span>

                <h2 class="mt-2 font-['Manrope'] text-2xl font-extrabold text-[#25344F]">
                    Manajemen Sumber Daya Manusia
                </h2>

                <p class="mt-2 text-sm text-[#617891]">
                    Akses fungsi utama untuk mengelola lowongan, pengajuan,
                    proses seleksi, dan laporan rekrutmen.
                </p>
            </div>

            {{-- EMPAT MENU UTAMA --}}
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- 1. MANAJEMEN LOWONGAN --}}
                <a href="{{ route('hr.vacancies.index') }}"
                   class="group block rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#632024]/40 hover:shadow-xl">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D5B893]/25 text-[#25344F] transition group-hover:bg-[#25344F] group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 font-['Manrope'] text-lg font-bold text-[#25344F]">
                        Manajemen Lowongan
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-[#617891]">
                        Mengelola informasi lowongan pekerjaan dan kebutuhan
                        penerimaan, mulai dari penambahan posisi, persyaratan,
                        kuota, hingga batas waktu pendaftaran.
                    </p>

                    <div class="mt-5 border-t border-[#D5B893]/40 pt-4">
                        <span class="text-xs font-semibold text-[#617891]">
                            Pengelolaan Lowongan
                        </span>
                    </div>
                </a>

                {{-- 2. DATA PENGAJUAN --}}
                <a href="{{ route('hr.applications.index') }}"
                   class="group block rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#632024]/40 hover:shadow-xl">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#617891]/15 text-[#25344F] transition group-hover:bg-[#25344F] group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8zm8 10v-2a4 4 0 00-3-3.87m0-11.13a4 4 0 010 7.75"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 font-['Manrope'] text-lg font-bold text-[#25344F]">
                        Data Pengajuan
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-[#617891]">
                        Melihat seluruh pengajuan yang masuk, baik lamaran kerja
                        maupun magang SMA/SMK dan mahasiswa, termasuk pencarian,
                        filter, identitas, serta detail pengajuan.
                    </p>

                    <div class="mt-5 border-t border-[#D5B893]/40 pt-4">
                        <span class="text-xs font-semibold text-[#617891]">
                            Data Seluruh Pelamar
                        </span>
                    </div>
                </a>

                {{-- 3. PROSES SELEKSI --}}
                <a href="{{ route('hr.selections.index') }}"
                   class="group block rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#632024]/40 hover:shadow-xl">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#632024]/10 text-[#632024] transition group-hover:bg-[#632024] group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 12l2 2 4-4m5-3v12a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2z"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 font-['Manrope'] text-lg font-bold text-[#25344F]">
                        Proses Seleksi
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-[#617891]">
                        Memeriksa dan memverifikasi dokumen, memberikan catatan
                        evaluasi, memperbarui status seleksi, serta menentukan
                        keputusan penerimaan pelamar.
                    </p>

                    <div class="mt-5 border-t border-[#D5B893]/40 pt-4">
                        <span class="text-xs font-semibold text-[#617891]">
                            Evaluasi dan Keputusan
                        </span>
                    </div>
                </a>

                {{-- 4. LAPORAN REKRUTMEN --}}
                <a href="{{ route('hr.reports.index') }}"
                   class="group block rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#632024]/40 hover:shadow-xl">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#617891]/15 text-[#25344F] transition group-hover:bg-[#25344F] group-hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 3v18h18M18 17V9m-5 8V5m-5 12v-4"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 font-['Manrope'] text-lg font-bold text-[#25344F]">
                        Laporan Rekrutmen
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-[#617891]">
                        Menampilkan rekapitulasi jumlah pengajuan kerja dan magang,
                        hasil seleksi berdasarkan status, serta laporan penerimaan
                        berdasarkan periode tertentu.
                    </p>

                    <div class="mt-5 border-t border-[#D5B893]/40 pt-4">
                        <span class="text-xs font-semibold text-[#617891]">
                            Rekapitulasi Penerimaan
                        </span>
                    </div>
                </a>

            </div>
        </div>

        {{-- AKTIVITAS TERBARU --}}
        <div class="mt-12 grid gap-6 lg:grid-cols-3">

            {{-- TABEL PENGAJUAN TERBARU --}}
            <div class="overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white shadow-sm lg:col-span-2">

                <div class="border-b border-[#D5B893]/40 p-6">
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                        Aktivitas
                    </span>

                    <h2 class="mt-2 font-['Manrope'] text-xl font-extrabold text-[#25344F]">
                        Pengajuan Terbaru
                    </h2>

                    <p class="mt-2 text-sm text-[#617891]">
                        Daftar pengajuan terbaru yang masuk ke sistem.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-150 text-left text-sm">

                        <thead class="bg-[#25344F] text-xs uppercase tracking-wider text-white">
                            <tr>
                                <th class="px-6 py-4 font-bold">Nama Pelamar</th>
                                <th class="px-6 py-4 font-bold">Jenis Pengajuan</th>
                                <th class="px-6 py-4 font-bold">Tanggal</th>
                                <th class="px-6 py-4 font-bold">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#D5B893]/40">

                            @forelse ($latestApplications ?? [] as $application)

                                @php
                                    $applicationTypeLabel = match ($application->application_type) {
                                        'job' => 'Lamaran Kerja',
                                        'internship' => 'Magang',
                                        default => ucfirst($application->application_type ?? '-'),
                                    };

                                    $status = $application->status;

                                    $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status ?? '-'));

                                    $statusClass = $statusClasses[$status] ?? 'border-gray-200 bg-gray-50 text-gray-600';
                                @endphp

                                <tr class="transition hover:bg-[#D5B893]/10">

                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-[#25344F]">
                                            {{ $application->full_name }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#617891]">
                                            {{ $application->email }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-[#617891]">
                                        <span class="font-medium">
                                            {{ $applicationTypeLabel }}
                                        </span>

                                        @if ($application->application_type === 'internship' && $application->internshipDetail)
                                            <p class="mt-1 text-xs text-[#617891]">
                                                {{ $application->internshipDetail->category === 'school' ? 'SMA/SMK' : 'Mahasiswa' }}
                                            </p>
                                        @elseif ($application->application_type === 'job' && $application->jobDetail)
                                            <p class="mt-1 text-xs text-[#617891]">
                                                {{ $application->jobDetail->position }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-[#617891]">
                                        {{ $application->submitted_at
                                            ? \Carbon\Carbon::parse($application->submitted_at)->translatedFormat('d M Y')
                                            : '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex whitespace-nowrap rounded-full border px-3 py-1 text-xs font-bold {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#D5B893]/20 text-[#6F4D38]">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M8 7h8m-8 4h8m-8 4h5m-9 5h14a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v13a2 2 0 002 2z"/>
                                            </svg>
                                        </div>

                                        <p class="mt-4 font-semibold text-[#25344F]">
                                            Belum Ada Pengajuan
                                        </p>

                                        <p class="mt-1 text-sm text-[#617891]">
                                            Data pengajuan pelamar akan ditampilkan di sini setelah tersedia.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="border-t border-[#D5B893]/40 px-6 py-4">
                    <p class="text-xs text-[#617891]">
                        Menampilkan maksimal 5 pengajuan terbaru dari database.
                    </p>
                </div>

            </div>

            {{-- INFORMASI HR --}}
            <aside class="relative overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">
                <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full bg-[#D5B893]/20"></div>

                <div class="relative">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#25344F] text-[#D5B893]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 9v3m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>
                    </div>

                    <h3 class="mt-5 font-['Manrope'] text-lg font-extrabold text-[#25344F]">
                        Informasi HR
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-[#617891]">
                        Pastikan setiap pengajuan pelamar diperiksa
                        berdasarkan persyaratan dan ketentuan penerimaan.
                    </p>

                    <div class="mt-6 space-y-4">

                        <div class="flex gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#632024]"></span>
                            <p class="text-sm leading-6 text-[#617891]">
                                Periksa kelengkapan dokumen setiap pelamar.
                            </p>
                        </div>

                        <div class="flex gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#6F4D38]"></span>
                            <p class="text-sm leading-6 text-[#617891]">
                                Perbarui status seleksi sesuai tahapan penerimaan.
                            </p>
                        </div>

                        <div class="flex gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#D5B893]"></span>
                            <p class="text-sm leading-6 text-[#617891]">
                                Sampaikan hasil seleksi kepada pelamar.
                            </p>
                        </div>

                    </div>
                </div>
            </aside>

        </div>

        {{-- KEMBALI KE BERANDA --}}
        <div class="mt-10 border-t border-[#D5B893]/50 pt-6">
            <a href="{{ url('/') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-[#632024] transition hover:text-[#25344F]">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>

                Kembali ke Beranda
            </a>
        </div>

    </section>

</main>

@endsection
