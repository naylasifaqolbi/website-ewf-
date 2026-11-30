
@extends('layouts.public')

@section('title', 'Manajemen Lowongan | HR')

@section('content')
<main class="min-h-screen bg-[#FFF9F0] px-5 py-10">
    <div class="mx-auto max-w-7xl">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#632024]">Human Resources</p>
                <h1 class="mt-2 text-3xl font-extrabold text-[#25344F]">Manajemen Lowongan</h1>
                <p class="mt-2 text-sm text-[#617891]">Kelola informasi dan kebutuhan lowongan pekerjaan.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard.hr') }}"
                   class="rounded-xl border border-[#D5B893] bg-white px-5 py-3 text-sm font-bold text-[#25344F]">
                    Kembali
                </a>
                <a href="{{ route('hr.vacancies.create') }}"
                   class="rounded-xl bg-[#632024] px-5 py-3 text-sm font-bold text-white">
                    + Tambah Lowongan
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mt-6 rounded-xl bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <section class="mt-8 rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('hr.vacancies.index') }}"
                  class="grid gap-3 md:grid-cols-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari posisi atau divisi..."
                       class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm md:col-span-2">

                <select name="status" class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm">
                    <option value="">Semua Status</option>
                    <option value="open" @selected(request('status') === 'open')>Dibuka</option>
                    <option value="closed" @selected(request('status') === 'closed')>Ditutup</option>
                </select>

                <div class="flex gap-2">
                    <button class="flex-1 rounded-xl bg-[#25344F] px-4 py-3 text-sm font-bold text-white">
                        Cari
                    </button>
                    <a href="{{ route('hr.vacancies.index') }}"
                       class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm font-bold text-[#25344F]">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <section class="mt-6 overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-212.5 text-left text-sm">
                    <thead class="bg-[#25344F] text-white">
                        <tr>
                            <th class="px-5 py-4">Posisi</th>
                            <th class="px-5 py-4">Divisi</th>
                            <th class="px-5 py-4">Kuota</th>
                            <th class="px-5 py-4">Batas Pendaftaran</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#D5B893]/30">
                        @forelse($vacancies as $vacancy)
                            <tr>
                                <td class="px-5 py-4 font-bold text-[#25344F]">
                                    {{ $vacancy->title }}
                                </td>
                                <td class="px-5 py-4 text-[#617891]">
                                    {{ $vacancy->department ?: '-' }}
                                </td>
                                <td class="px-5 py-4">{{ $vacancy->quota }}</td>
                                <td class="px-5 py-4">
                                    {{ $vacancy->deadline?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-bold
                                        {{ $vacancy->status === 'open' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                        {{ $vacancy->status === 'open' ? 'Dibuka' : 'Ditutup' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('hr.vacancies.edit', $vacancy) }}"
                                           class="rounded-lg bg-[#D5B893]/30 px-3 py-2 text-xs font-bold text-[#25344F]">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('hr.vacancies.status', $vacancy) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status"
                                                   value="{{ $vacancy->status === 'open' ? 'closed' : 'open' }}">
                                            <button class="rounded-lg bg-[#25344F] px-3 py-2 text-xs font-bold text-white">
                                                {{ $vacancy->status === 'open' ? 'Tutup' : 'Buka' }}
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('hr.vacancies.destroy', $vacancy) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-[#617891]">
                                    Belum ada data lowongan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#D5B893]/30 p-5">
                {{ $vacancies->links() }}
            </div>
        </section>
    </div>
</main>
@endsection
