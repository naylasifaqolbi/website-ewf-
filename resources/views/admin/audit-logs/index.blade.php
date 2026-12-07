
@extends('layouts.admin')

@section('title', 'Audit Log | PT Equityworld Futures')
@section('page-heading', 'Audit Log')

@section('content')
<div class="min-h-screen bg-[#F7F1EB] py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-[#8A3545]">
                    Administrator
                </p>
                <h1 class="mt-2 text-3xl font-bold text-[#632024]">
                    Audit Log
                </h1>
                <p class="mt-2 text-sm text-[#292323]/70">
                    Riwayat aktivitas dan perubahan yang dilakukan pengguna sistem.
                </p>
            </div>

            
        </div>

        {{-- SUMMARY --}}
        <div class="mb-6 grid gap-4 sm:grid-cols-2">

            <div class="rounded-2xl border border-[#EAD9C5] bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total Aktivitas Tercatat
                </p>
                <p class="mt-2 text-3xl font-bold text-[#632024]">
                    {{ $totalLogs }}
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Seluruh aktivitas dalam sistem
                </p>
            </div>

            <div class="rounded-2xl border border-[#EAD9C5] bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Hasil Pencarian
                </p>
                <p class="mt-2 text-3xl font-bold text-[#25344F]">
                    {{ $logs->total() }}
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Aktivitas sesuai filter yang dipilih
                </p>
            </div>

        </div>

        {{-- SEARCH DAN FILTER AUDIT LOG --}}
        <div class="mb-6 rounded-2xl border border-[#EAD9C5] bg-white p-6 shadow-sm">

            <form action="{{ route('admin.audit-logs.index') }}"
                method="GET"
                class="grid gap-4 md:grid-cols-2">

                {{-- PENCARIAN --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#632024]">
                        Pencarian
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama, email, aktivitas, atau deskripsi..."
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#8A3545] focus:ring-2 focus:ring-[#8A3545]/10"
                    >
                </div>

                {{-- JENIS AKTIVITAS --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#632024]">
                        Jenis Aktivitas
                    </label>

                    <select
                        name="action"
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#8A3545]">

                        <option value="">Semua Aktivitas</option>

                        <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>
                            Login
                        </option>

                        <option value="logout" {{ request('action') === 'logout' ? 'selected' : '' }}>
                            Logout
                        </option>

                        <option value="login_failed" {{ request('action') === 'login_failed' ? 'selected' : '' }}>
                            Login Gagal
                        </option>

                        <option value="activate_account" {{ request('action') === 'activate_account' ? 'selected' : '' }}>
                            Aktivasi Akun
                        </option>

                        <option value="deactivate_account" {{ request('action') === 'deactivate_account' ? 'selected' : '' }}>
                            Nonaktifkan Akun
                        </option>

                        <option value="update_role" {{ request('action') === 'update_role' ? 'selected' : '' }}>
                            Perubahan Role
                        </option>

                    </select>
                </div>

                {{-- TANGGAL MULAI --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#632024]">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#8A3545]"
                    >
                </div>

                {{-- TANGGAL AKHIR --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#632024]">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        min="{{ request('date_from') }}"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#8A3545]"
                    >
                </div>

                {{-- BUTTON --}}
                <div class="flex flex-wrap gap-2 md:col-span-2">

                    <button
                        type="submit"
                        class="rounded-xl bg-[#632024] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#8A3545]">
                        Terapkan Filter
                    </button>

                    <a
                        href="{{ route('admin.audit-logs.index') }}"
                        class="rounded-xl border border-[#EAD9C5] px-6 py-3 text-sm font-semibold text-[#632024] transition hover:bg-[#F7F1EB]">
                        Reset Filter
                    </a>

                </div>

            </form>

            @if($errors->any())
                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

        </div>

        {{-- Audit Log Table --}}
        <div class="overflow-hidden rounded-2xl border border-[#EAD9C5] bg-white shadow-sm">
            <div class="border-b border-[#EAD9C5] px-6 py-5">
                <h2 class="font-bold text-[#632024]">Riwayat Aktivitas</h2>
                <p class="mt-1 text-xs text-gray-500">
                    Menampilkan aktivitas berdasarkan filter dengan data terbaru di urutan teratas.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left text-sm">
                    <thead class="bg-[#F7F1EB] text-xs uppercase tracking-wider text-[#632024]">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Pengguna</th>
                            <th class="px-6 py-4">Aktivitas</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4">IP Address</th>
                            <th class="px-6 py-4">Waktu</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($logs as $log)
                            <tr class="transition hover:bg-[#F7F1EB]/50">
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $logs->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $log->user?->name ?? 'Pengguna tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $log->user?->email ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4">
                                    @php
                                        $actionLabels = [
                                            'activate_account' => 'Aktivasi Akun',
                                            'deactivate_account' => 'Nonaktifkan Akun',
                                            'update_role' => 'Perubahan Role',
                                            'login' => 'Login',
                                            'logout' => 'Logout',
                                            'login_failed' => 'Login Gagal',
                                        ];
                                    @endphp

                                    <span class="inline-flex rounded-full bg-[#632024]/10 px-3 py-1 text-xs font-semibold text-[#632024]">
                                        {{ $actionLabels[$log->action] ?? $log->action }}
                                    </span>
                                </td>

                                <td class="max-w-xs px-6 py-4 text-gray-600">
                                    {{ $log->description }}
                                </td>

                                <td class="px-6 py-4 font-mono text-xs text-gray-500">
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    {{ $log->created_at->format('d M Y, H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="font-semibold text-gray-600">
                                        Belum ada aktivitas tercatat.
                                    </p>
                                    <p class="mt-1 text-sm text-gray-400">
                                        Aktivitas admin akan muncul di halaman ini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($logs->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
