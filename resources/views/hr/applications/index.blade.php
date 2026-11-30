
@extends('layouts.public')

@section('title', 'Data Pengajuan | HR')

@section('content')
@php
    $statusLabels = [
        'pending' => 'Menunggu Review',
        'in_selection' => 'Dalam Seleksi',
        'accepted' => 'Diterima',
        'rejected' => 'Tidak Diterima',
        'completed' => 'Selesai',
    ];
@endphp

<main class="min-h-screen bg-[#FFF9F0] px-5 py-10">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#632024]">Human Resources</p>
                <h1 class="mt-2 text-3xl font-extrabold text-[#25344F]">Data Pengajuan</h1>
                <p class="mt-2 text-sm text-[#617891]">Daftar seluruh pelamar kerja dan peserta magang.</p>
            </div>
            <a href="{{ route('dashboard.hr') }}"
               class="rounded-xl border border-[#D5B893] bg-white px-5 py-3 text-sm font-bold text-[#25344F]">
                Kembali ke Dashboard
            </a>
        </div>

        @if($errors->any())
            <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <section class="mt-8 rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('hr.applications.index') }}"
                  class="grid gap-3 md:grid-cols-4">
                <input name="search" value="{{ request('search') }}"
                       placeholder="Cari nama, email, telepon..."
                       class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm">

                <select name="type" class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm">
                    <option value="">Semua Jenis</option>
                    <option value="job" @selected(request('type') === 'job')>Lamaran Kerja</option>
                    <option value="internship" @selected(request('type') === 'internship')>Magang</option>
                </select>

                <select name="status" class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm">
                    <option value="">Semua Status</option>
                    @foreach($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button class="flex-1 rounded-xl bg-[#25344F] px-4 py-3 text-sm font-bold text-white">Filter</button>
                    <a href="{{ route('hr.applications.index') }}"
                       class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm font-bold text-[#25344F]">Reset</a>
                </div>
            </form>
        </section>

        <section class="mt-6 overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-237.5 text-left text-sm">
                    <thead class="bg-[#25344F] text-white">
                        <tr>
                            <th class="px-5 py-4">Pelamar</th>
                            <th class="px-5 py-4">Jenis</th>
                            <th class="px-5 py-4">Kategori / Posisi</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D5B893]/30">
                        @forelse($applications as $application)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-bold text-[#25344F]">{{ $application->full_name }}</p>
                                    <p class="mt-1 text-xs text-[#617891]">{{ $application->email }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    {{ $application->application_type === 'job' ? 'Lamaran Kerja' : 'Magang' }}
                                </td>
                                <td class="px-5 py-4">
                                    @if($application->application_type === 'job')
                                        {{ $application->jobDetail?->position ?? '-' }}
                                    @elseif($application->internshipDetail?->category === 'school')
                                        Magang SMA/SMK
                                    @elseif($application->internshipDetail?->category === 'college')
                                        Magang Mahasiswa
                                    @else
                                        Magang
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    {{ $application->submitted_at?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $statusLabels[$application->status] ?? $application->status }}
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('hr.applications.show', $application) }}"
                                       class="rounded-lg bg-[#632024] px-4 py-2 text-xs font-bold text-white">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-12 text-center text-[#617891]">Belum ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-[#D5B893]/30 p-5">{{ $applications->links() }}</div>
        </section>
    </div>
</main>
@endsection
