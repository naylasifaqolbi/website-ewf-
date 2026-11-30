
@extends('layouts.public')

@section('title', 'Detail Pendaftar | Dashboard HR')

@section('content')

@php
    $statusLabels = [
        'pending' => 'Pending',
        'in_selection' => 'In Selection',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
        'completed' => 'Completed',
    ];

    $documentLabels = [
        'cv' => 'Curriculum Vitae (CV)',
        'school_letter' => 'Surat Pengantar Sekolah',
        'school_report' => 'Rapor',
        'college_letter' => 'Surat Pengantar Kampus',
        'college_transcript' => 'Transkrip Nilai',
        'additional_document' => 'Dokumen Tambahan',
        'cover_letter' => 'Surat Lamaran',
    ];

    // Dokumen yang diterbitkan oleh HR
    $loa = $application->generatedDocuments
        ->firstWhere('document_type', 'loa');

    $certificate = $application->generatedDocuments
        ->firstWhere('document_type', 'completion_certificate');
@endphp

<main class="min-h-screen bg-[#FFF9F0] px-5 py-10 lg:px-8">

    <div class="mx-auto max-w-5xl">

        {{-- HEADER --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#632024]">
                    Human Resources
                </p>

                <h1 class="mt-2 text-3xl font-extrabold text-[#25344F]">
                    Detail Pengajuan
                </h1>

                <p class="mt-2 text-sm text-[#617891]">
                    Informasi lengkap pendaftar dan proses seleksi.
                </p>
            </div>

            <a href="{{ route('hr.applications.index') }}"
               class="inline-flex w-fit items-center gap-2 rounded-xl border border-[#D5B893] bg-white px-5 py-3 text-sm font-bold text-[#25344F] hover:bg-[#D5B893]/20">
                ← Kembali
            </a>

        </div>


        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="mt-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif


        {{-- IDENTITAS --}}
        <section class="mt-8 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

            <h2 class="text-xl font-extrabold text-[#25344F]">
                Informasi Pendaftar
            </h2>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs text-[#617891]">Nama Lengkap</p>
                    <p class="mt-1 font-bold text-[#25344F]">
                        {{ $application->full_name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#617891]">Email</p>
                    <p class="mt-1 font-semibold text-[#25344F]">
                        {{ $application->email }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#617891]">Nomor Telepon</p>
                    <p class="mt-1 font-semibold text-[#25344F]">
                        {{ $application->phone }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#617891]">Jenis Pengajuan</p>
                    <p class="mt-1 font-semibold text-[#25344F]">
                        {{ $application->application_type === 'internship' ? 'Magang' : 'Lamaran Kerja' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#617891]">Tempat, Tanggal Lahir</p>
                    <p class="mt-1 font-semibold text-[#25344F]">
                        {{ $application->birth_place ?? '-' }},
                        {{ $application->birth_date?->format('d M Y') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#617891]">Jenis Kelamin</p>
                    <p class="mt-1 font-semibold text-[#25344F]">
                        {{ $application->gender ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#617891]">Status Pernikahan</p>
                    <p class="mt-1 font-semibold text-[#25344F]">
                        {{ $application->marital_status ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-[#617891]">Tanggal Pengajuan</p>
                    <p class="mt-1 font-semibold text-[#25344F]">
                        {{ $application->submitted_at?->format('d M Y H:i') ?? '-' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs text-[#617891]">Alamat</p>
                    <p class="mt-1 leading-7 text-[#25344F]">
                        {{ $application->address }}
                    </p>
                </div>

            </div>

        </section>


        {{-- DETAIL MAGANG --}}
        @if ($application->application_type === 'internship' && $application->internshipDetail)

            @php
                $internship = $application->internshipDetail;
            @endphp

            <section class="mt-6 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

                <h2 class="text-xl font-extrabold text-[#25344F]">
                    Detail Pendaftaran Magang
                </h2>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">

                    @if ($internship->category === 'school')

                        <div>
                            <p class="text-xs text-[#617891]">Jenis Sekolah</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->school_type ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Nama Sekolah</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->school_name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">NIS/NISN</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->school_identification_number ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Jurusan</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->school_major ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Kelas</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->school_grade ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Guru Pembimbing</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->school_supervisor ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Tahun Ajaran</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->academic_year ?? '-' }}
                            </p>
                        </div>

                    @else

                        <div>
                            <p class="text-xs text-[#617891]">Jenjang Kuliah</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->college_level ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Universitas</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->university_name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Fakultas</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->faculty ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Program Studi</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->study_program ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">NIM</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->student_identification_number ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Semester</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->semester ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-[#617891]">Dosen Pembimbing</p>
                            <p class="mt-1 font-semibold text-[#25344F]">
                                {{ $internship->college_supervisor ?? '-' }}
                            </p>
                        </div>

                    @endif

                    <div>
                        <p class="text-xs text-[#617891]">Bidang Magang</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $internship->internship_field }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Tanggal Mulai</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $internship->start_date?->format('d M Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Tanggal Selesai</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $internship->end_date?->format('d M Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Durasi</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $internship->duration ?? '-' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs text-[#617891]">Tujuan Magang</p>
                        <p class="mt-1 leading-7 text-[#25344F]">
                            {{ $internship->internship_objective ?? '-' }}
                        </p>
                    </div>

                </div>

            </section>

        @endif


        {{-- DOKUMEN TERBITAN HR --}}
        @if ($application->application_type === 'internship')

            <section class="mt-6 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

                <div class="mb-5">
                    <h2 class="text-xl font-extrabold text-[#25344F]">
                        Dokumen Magang
                    </h2>

                    <p class="mt-2 text-sm text-[#617891]">
                        Dokumen yang diterbitkan oleh HR untuk peserta magang.
                    </p>
                </div>

                <div class="space-y-4">

                    {{-- SURAT KETERANGAN MAGANG / LOA --}}
                    <div class="rounded-xl border border-[#D5B893]/50 p-5">

                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                            <div>
                                <h3 class="font-bold text-[#25344F]">
                                    Surat Keterangan Magang (LOA)
                                </h3>

                                @if ($loa)

                                    <p class="mt-2 text-sm font-semibold text-green-700">
                                        ✓ Sudah diterbitkan
                                    </p>

                                    <p class="mt-1 text-xs text-[#617891]">
                                        Nomor: {{ $loa->document_number }}
                                    </p>

                                    <p class="mt-1 text-xs text-[#617891]">
                                        Tanggal penerbitan:
                                        {{ $loa->issued_at?->format('d M Y H:i') ?? '-' }}
                                    </p>

                                @else

                                    @if ($application->status === 'accepted')

                                        <p class="mt-2 text-sm text-yellow-700">
                                            LOA belum tersedia. Periksa proses penerbitan dokumen.
                                        </p>

                                    @else

                                        <p class="mt-2 text-sm text-[#617891]">
                                            LOA akan diterbitkan otomatis ketika pengajuan magang diterima.
                                        </p>

                                    @endif

                                @endif
                            </div>

                            @if ($loa)

                                <a
                                    href="{{ route('hr.generated-documents.download', $loa->id) }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#25344F] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#632024]"
                                >
                                    Unduh LOA
                                </a>

                            @endif

                        </div>

                    </div>


                    {{-- SERTIFIKAT PENYELESAIAN MAGANG --}}
                    <div class="rounded-xl border border-[#D5B893]/50 p-5">

                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                            <div>
                                <h3 class="font-bold text-[#25344F]">
                                    Sertifikat Penyelesaian Magang
                                </h3>

                                @if ($certificate)

                                    <p class="mt-2 text-sm font-semibold text-green-700">
                                        ✓ Sudah diterbitkan
                                    </p>

                                    <p class="mt-1 text-xs text-[#617891]">
                                        Nomor: {{ $certificate->document_number }}
                                    </p>

                                    <p class="mt-1 text-xs text-[#617891]">
                                        Tanggal penerbitan:
                                        {{ $certificate->issued_at?->format('d M Y H:i') ?? '-' }}
                                    </p>

                                @else

                                    @if ($application->internshipDetail?->end_date)

                                        <p class="mt-2 text-sm text-[#617891]">
                                            Sertifikat akan diterbitkan otomatis setelah periode magang selesai.
                                        </p>

                                        <p class="mt-1 text-xs text-[#617891]">
                                            Periode selesai:
                                            {{ $application->internshipDetail->end_date->format('d M Y') }}
                                        </p>

                                    @else

                                        <p class="mt-2 text-sm text-red-600">
                                            Tanggal selesai magang belum tersedia.
                                        </p>

                                    @endif

                                @endif
                            </div>

                            @if ($certificate)

                                <a
                                    href="{{ route('hr.generated-documents.download', $certificate->id) }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#25344F] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#632024]"
                                >
                                    Unduh Sertifikat
                                </a>

                            @endif

                        </div>

                    </div>

                </div>

            </section>

        @endif


        {{-- DETAIL LAMARAN KERJA --}}
        @if ($application->application_type === 'job' && $application->jobDetail)

            @php
                $job = $application->jobDetail;
            @endphp

            <section class="mt-6 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

                <h2 class="text-xl font-extrabold text-[#25344F]">
                    Detail Lamaran Kerja
                </h2>

                <div class="mt-6 grid gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-[#617891]">Posisi Dilamar</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $job->position }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Pendidikan Terakhir</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $job->education_level }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Institusi</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $job->institution }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Jurusan</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $job->major ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Tahun Lulus</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $job->graduation_year ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Pengalaman</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $job->experience_level ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Tanggal Tersedia</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $job->available_date?->format('d M Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#617891]">Nilai</p>
                        <p class="mt-1 font-semibold text-[#25344F]">
                            {{ $job->grade ?? '-' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs text-[#617891]">Keahlian</p>
                        <p class="mt-1 leading-7 text-[#25344F]">
                            {{ $job->skills ?? '-' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs text-[#617891]">Pengalaman Kerja</p>
                        <p class="mt-1 leading-7 text-[#25344F]">
                            {{ $job->work_experience ?? '-' }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs text-[#617891]">Motivasi</p>
                        <p class="mt-1 leading-7 text-[#25344F]">
                            {{ $job->motivation }}
                        </p>
                    </div>

                </div>

            </section>

        @endif


        {{-- DOKUMEN PENDAFTAR --}}
        <section class="mt-6 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

            <h2 class="text-xl font-extrabold text-[#25344F]">
                Dokumen Pendaftar
            </h2>

            <p class="mt-2 text-sm text-[#617891]">
                Periksa dokumen yang telah diunggah dan catat hasil verifikasinya.
            </p>

            <div class="mt-6 space-y-5">

                @forelse ($application->documents as $document)

                    <div class="rounded-xl border border-[#D5B893]/50 p-5">

                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                            <div>
                                <h3 class="font-bold text-[#25344F]">
                                    {{ $documentLabels[$document->document_type] ?? ucwords(str_replace('_', ' ', $document->document_type)) }}
                                </h3>

                                <p class="mt-1 text-xs text-[#617891]">
                                    {{ $document->original_name }}
                                </p>

                                <p class="mt-1 text-xs text-[#617891]">
                                    Ukuran:
                                    {{ $document->file_size ? number_format($document->file_size / 1024, 1) . ' KB' : '-' }}
                                </p>
                            </div>

                            <div>
                                @if ($document->is_verified)
                                    <span class="rounded-full bg-green-100 px-3 py-2 text-xs font-bold text-green-700">
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="rounded-full bg-yellow-100 px-3 py-2 text-xs font-bold text-yellow-800">
                                        Belum Diverifikasi
                                    </span>
                                @endif
                            </div>

                        </div>

                        <div class="mt-4 flex flex-wrap gap-3">

                            <a
                                href="{{ route('hr.documents.download', $document->id) }}"
                                class="inline-flex items-center rounded-lg bg-[#25344F] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#632024]"
                            >
                                Unduh Dokumen
                            </a>

                        </div>

                        <form
                            action="{{ route('hr.documents.verify', $document->id) }}"
                            method="POST"
                            class="mt-5 border-t border-[#D5B893]/40 pt-5"
                        >

                            @csrf
                            @method('PATCH')

                            <label class="mb-2 block text-sm font-bold text-[#25344F]">
                                Hasil Verifikasi
                            </label>

                            <select
                                name="is_verified"
                                required
                                class="w-full rounded-xl border border-[#D5B893] px-4 py-3 text-sm outline-none focus:border-[#632024] sm:max-w-xs"
                            >
                                <option value="1" {{ $document->is_verified ? 'selected' : '' }}>
                                    Terverifikasi
                                </option>

                                <option value="0" {{ !$document->is_verified ? 'selected' : '' }}>
                                    Belum Terverifikasi
                                </option>
                            </select>

                            <label class="mb-2 mt-4 block text-sm font-bold text-[#25344F]">
                                Catatan Verifikasi
                            </label>

                            <textarea
                                name="verification_note"
                                rows="3"
                                placeholder="Contoh: Dokumen sudah sesuai atau perlu perbaikan..."
                                class="w-full rounded-xl border border-[#D5B893] px-4 py-3 text-sm outline-none focus:border-[#632024]"
                            >{{ old('verification_note', $document->verification_note) }}</textarea>

                            <button
                                type="submit"
                                class="mt-4 rounded-xl bg-[#632024] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#25344F]"
                            >
                                Simpan Verifikasi
                            </button>

                        </form>

                        @if ($document->verified_at)
                            <p class="mt-3 text-xs text-[#617891]">
                                Diperiksa oleh:
                                {{ $document->verifier?->name ?? 'Akun HR tidak tersedia' }}
                                pada
                                {{ $document->verified_at->format('d M Y H:i') }}
                            </p>
                        @endif

                    </div>

                @empty

                    <div class="rounded-xl bg-[#D5B893]/10 px-5 py-10 text-center">
                        <p class="font-bold text-[#25344F]">
                            Belum ada dokumen yang diunggah.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>


        {{-- PERUBAHAN STATUS --}}
        <section class="mt-6 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

            <h2 class="text-xl font-extrabold text-[#25344F]">
                Proses Seleksi
            </h2>

            <p class="mt-2 text-sm text-[#617891]">
                Status saat ini:
                <strong>
                    {{ $statusLabels[$application->status] ?? $application->status }}
                </strong>
            </p>

            <form
                action="{{ route('hr.applications.status', $application->id) }}"
                method="POST"
                class="mt-6"
            >

                @csrf
                @method('PATCH')

                <label for="status"
                       class="mb-2 block text-sm font-bold text-[#25344F]">
                    Perbarui Status Pengajuan
                </label>

                <select
                    name="status"
                    id="status"
                    required
                    class="w-full rounded-xl border border-[#D5B893] px-4 py-3 text-sm outline-none focus:border-[#632024] sm:max-w-md"
                >

                    @foreach ($statusLabels as $value => $label)

                        <option
                            value="{{ $value }}"
                            {{ old('status', $application->status) === $value ? 'selected' : '' }}
                        >
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

                <label for="note"
                       class="mb-2 mt-5 block text-sm font-bold text-[#25344F]">
                    Catatan HR
                </label>

                <textarea
                    name="note"
                    id="note"
                    rows="4"
                    placeholder="Tuliskan catatan atau hasil evaluasi..."
                    class="w-full rounded-xl border border-[#D5B893] px-4 py-3 text-sm outline-none focus:border-[#632024]"
                >{{ old('note') }}</textarea>

                <button
                    type="submit"
                    class="mt-5 rounded-xl bg-[#632024] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#25344F]"
                >
                    Simpan Perubahan Status
                </button>

            </form>

        </section>


        {{-- RIWAYAT STATUS --}}
        <section class="mt-6 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

            <h2 class="text-xl font-extrabold text-[#25344F]">
                Riwayat Perubahan Status
            </h2>

            <div class="mt-6 space-y-5">

                @forelse ($application->statusHistories as $history)

                    <div class="border-l-2 border-[#632024] pl-5">

                        <p class="font-bold text-[#25344F]">
                            {{ $statusLabels[$history->old_status] ?? 'Pengajuan dibuat' }}
                            →
                            {{ $statusLabels[$history->new_status] ?? $history->new_status }}
                        </p>

                        <p class="mt-1 text-xs text-[#617891]">
                            {{ $history->created_at->format('d M Y H:i') }}
                            ·
                            {{ $history->changedBy?->name ?? 'HR' }}
                        </p>

                        @if ($history->note)
                            <p class="mt-2 text-sm leading-6 text-[#617891]">
                                {{ $history->note }}
                            </p>
                        @endif

                    </div>

                @empty

                    <p class="text-sm text-[#617891]">
                        Belum ada perubahan status yang tercatat.
                    </p>

                @endforelse

            </div>

        </section>

    </div>

</main>

@endsection
