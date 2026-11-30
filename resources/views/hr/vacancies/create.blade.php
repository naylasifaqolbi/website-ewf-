
@extends('layouts.public')

@section('title', 'Tambah Lowongan | HR')

@section('content')
<main class="min-h-screen bg-[#FFF9F0] px-5 py-10">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('hr.vacancies.index') }}" class="text-sm font-bold text-[#632024]">← Kembali ke Lowongan</a>

        <div class="mt-5 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-extrabold text-[#25344F]">Tambah Lowongan</h1>
            <p class="mt-2 text-sm text-[#617891]">Lengkapi informasi lowongan pekerjaan.</p>

            @if($errors->any())
                <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('hr.vacancies.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#25344F]">Nama Posisi *</label>
                    <input name="title" value="{{ old('title') }}" required
                           class="w-full rounded-xl border border-[#D5B893] px-4 py-3">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#25344F]">Divisi / Departemen</label>
                    <input name="department" value="{{ old('department') }}"
                           class="w-full rounded-xl border border-[#D5B893] px-4 py-3">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#25344F]">Deskripsi Pekerjaan *</label>
                    <textarea name="description" rows="5" required
                              class="w-full rounded-xl border border-[#D5B893] px-4 py-3">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#25344F]">Persyaratan *</label>
                    <textarea name="requirements" rows="5" required
                              class="w-full rounded-xl border border-[#D5B893] px-4 py-3">{{ old('requirements') }}</textarea>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-[#25344F]">Kuota *</label>
                        <input type="number" name="quota" min="1" value="{{ old('quota', 1) }}" required
                               class="w-full rounded-xl border border-[#D5B893] px-4 py-3">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-[#25344F]">Batas Pendaftaran</label>
                        <input type="date" name="deadline" value="{{ old('deadline') }}"
                               min="{{ now()->toDateString() }}"
                               class="w-full rounded-xl border border-[#D5B893] px-4 py-3">
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#25344F]">Status *</label>
                    <select name="status" required class="w-full rounded-xl border border-[#D5B893] px-4 py-3">
                        <option value="open" @selected(old('status', 'open') === 'open')>Dibuka</option>
                        <option value="closed" @selected(old('status') === 'closed')>Ditutup</option>
                    </select>
                </div>

                <div class="flex flex-wrap gap-3 pt-3">
                    <button class="rounded-xl bg-[#632024] px-6 py-3 text-sm font-bold text-white">
                        Simpan Lowongan
                    </button>
                    <a href="{{ route('hr.vacancies.index') }}"
                       class="rounded-xl border border-[#D5B893] px-6 py-3 text-sm font-bold text-[#25344F]">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
