
@extends('layouts.public')

@section('title', 'Detail Pengajuan | PT Equityworld Futures')

@section('content')
<div class="min-h-screen bg-[#F7F1EB] px-6 py-10">
    <div class="mx-auto max-w-7xl">

        {{-- HEADER --}}
        <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-[#8A3545]">
                    Admin / Executive Dashboard / Detail
                </p>

                <h1 class="mt-2 font-['Manrope'] text-3xl font-extrabold text-[#632024]">
                    Detail Pengajuan
                </h1>

                <p class="mt-2 text-sm text-[#617891]">
                    Rincian data pengajuan berdasarkan indikator Executive Dashboard.
                </p>
            </div>

            <a href="{{ route('admin.executive-dashboard', request()->only('period', 'date_from', 'date_to')) }}"
                class="rounded-xl border border-[#D5B893] bg-white px-5 py-3 text-sm font-bold text-[#632024] transition hover:bg-[#D5B893]/20">
                Kembali ke Executive Dashboard
            </a>
        </div>

        {{-- FILTER INFORMASI --}}
        <section class="mb-6 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#632024]">
                Hasil Penelusuran
            </h2>

            <div class="mt-4 flex flex-wrap gap-3">
                @if (!empty($validated['type']))
                    <span class="rounded-full bg-[#D5B893]/20 px-4 py-2 text-sm font-semibold text-[#632024]">
                        Jenis:
                        {{ $validated['type'] === 'internship' ? 'Magang' : 'Pekerjaan' }}
                    </span>
                @endif

                @if (!empty($validated['status']))
                    <span class="rounded-full bg-[#D5B893]/20 px-4 py-2 text-sm font-semibold text-[#632024]">
                        Status:
                        {{ [
                            'pending' => 'Menunggu',
                            'in_selection' => 'Dalam Seleksi',
                            'accepted' => 'Diterima',
                            'rejected' => 'Ditolak',
                            'completed' => 'Selesai',
                        ][$validated['status']] }}
                    </span>
                @endif

                <span class="rounded-full bg-[#617891]/10 px-4 py-2 text-sm font-semibold text-[#25344F]">
                    Total ditemukan: {{ $applications->total() }} pengajuan
                </span>
            </div>

            @if ($startDate && $endDate)
                <p class="mt-4 text-xs text-[#617891]">
                    Periode: {{ $startDate->format('d M Y') }}
                    – {{ $endDate->format('d M Y') }}
                </p>
            @else
                <p class="mt-4 text-xs text-[#617891]">
                    Periode: Semua data
                </p>
            @endif
        </section>

        {{-- TABEL PENGAJUAN --}}
        <section class="overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white shadow-sm">
            <div class="border-b border-[#D5B893]/30 p-6">
                <h2 class="text-lg font-bold text-[#632024]">
                    Daftar Pengajuan
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-[#25344F] text-xs uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-6 py-4">Pelamar</th>
                            <th class="px-6 py-4">Jenis Pengajuan</th>
                            <th class="px-6 py-4">Tanggal Pengajuan</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#D5B893]/30">
                        @forelse ($applications as $application)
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
                                    {{ $application->application_type === 'internship' ? 'Magang' : 'Pekerjaan' }}
                                </td>

                                <td class="px-6 py-4 text-[#617891]">
                                    {{ $application->submitted_at?->format('d M Y, H:i') ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    @php
                                        $statusLabels = [
                                            'pending' => 'Menunggu',
                                            'in_selection' => 'Dalam Seleksi',
                                            'accepted' => 'Diterima',
                                            'rejected' => 'Ditolak',
                                            'completed' => 'Selesai',
                                        ];

                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'in_selection' => 'bg-blue-100 text-blue-800',
                                            'accepted' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            'completed' => 'bg-gray-100 text-gray-800',
                                        ];
                                    @endphp

                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusColors[$application->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $statusLabels[$application->status] ?? $application->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-[#617891]">
                                    Tidak ada data pengajuan pada filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#D5B893]/30 px-6 py-4">
                {{ $applications->links() }}
            </div>
        </section>

    </div>
</div>
@endsection
