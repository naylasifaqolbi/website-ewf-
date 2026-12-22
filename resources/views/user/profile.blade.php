
@extends('layouts.public')

@section('title', 'Kelola Profil - PT Equityworld Futures')

@section('content')

<div class="min-h-screen bg-[#F7F1EB]/50 px-4 py-10 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-5xl">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('dashboard.user') }}"
            class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-[#617891] transition hover:text-[#632024]">
            <span>&larr;</span>
            Kembali ke Dashboard
        </a>

        {{-- HEADER HALAMAN --}}
        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-[#8A3545]">
                Pengaturan Akun
            </p>

            <h1 class="mt-2 text-3xl font-bold text-[#25344F]">
                Kelola Profil
            </h1>

            <p class="mt-2 text-sm leading-relaxed text-[#617891]">
                Perbarui informasi pribadi dan pengaturan keamanan akun Anda.
            </p>
        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('success_password'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                {{ session('success_password') }}
            </div>
        @endif

        {{-- INFORMASI AKUN --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="text-lg font-bold text-[#25344F]">
                    Informasi Akun
                </h2>
                <p class="mt-1 text-sm text-[#617891]">
                    Informasi identitas dan status akun Anda.
                </p>
            </div>

            <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center">

                {{-- AVATAR INISIAL --}}
                <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-[#25344F] text-3xl font-bold text-[#D5B893]">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="break-words text-xl font-bold text-[#25344F]">
                        {{ $user->name }}
                    </h3>

                    <p class="mt-1 break-all text-sm text-[#617891]">
                        {{ $user->email }}
                    </p>

                    <div class="mt-3 flex flex-wrap gap-2">

                        <span class="rounded-full bg-[#25344F]/10 px-3 py-1 text-xs font-semibold text-[#25344F]">
                            {{ ucfirst($user->role) }}
                        </span>

                        @if ($user->is_active)
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                Akun Aktif
                            </span>
                        @else
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                Akun Tidak Aktif
                            </span>
                        @endif

                    </div>
                </div>

            </div>
        </div>

        {{-- FORM INFORMASI PRIBADI --}}
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="text-lg font-bold text-[#25344F]">
                    Informasi Pribadi
                </h2>
                <p class="mt-1 text-sm text-[#617891]">
                    Informasi ini digunakan untuk keperluan komunikasi dan administrasi.
                </p>
            </div>

            <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-5 p-6">
                @csrf
                @method('PATCH')

                {{-- NAMA --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#25344F]">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="255"
                        autocomplete="name"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-[#25344F] outline-none transition focus:border-[#D5B893] focus:ring-2 focus:ring-[#D5B893]/20"
                    >

                    @error('name')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#25344F]">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        maxlength="255"
                        autocomplete="email"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-[#25344F] outline-none transition focus:border-[#D5B893] focus:ring-2 focus:ring-[#D5B893]/20"
                    >

                    @error('email')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NOMOR TELEPON --}}
                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-[#25344F]">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        maxlength="20"
                        autocomplete="tel"
                        placeholder="Masukkan nomor telepon"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-[#25344F] outline-none transition focus:border-[#D5B893] focus:ring-2 focus:ring-[#D5B893]/20"
                    >

                    @error('phone')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TOMBOL SIMPAN --}}
                <div class="flex justify-end border-t border-gray-100 pt-5">
                    <button
                        type="submit"
                        class="rounded-xl bg-[#632024] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#8A3545]">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>

        {{-- FORM GANTI PASSWORD --}}
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="text-lg font-bold text-[#25344F]">
                    Keamanan Akun
                </h2>
                <p class="mt-1 text-sm text-[#617891]">
                    Perbarui password untuk menjaga keamanan akun Anda.
                </p>
            </div>

            <form action="{{ route('user.profile.password') }}" method="POST" class="space-y-5 p-6">
                @csrf
                @method('PATCH')

                {{-- PASSWORD LAMA --}}
                <div>
                    <label for="current_password" class="mb-2 block text-sm font-semibold text-[#25344F]">
                        Password Saat Ini
                    </label>

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-[#25344F] outline-none transition focus:border-[#D5B893] focus:ring-2 focus:ring-[#D5B893]/20"
                    >

                    @error('current_password')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PASSWORD BARU --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#25344F]">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-[#25344F] outline-none transition focus:border-[#D5B893] focus:ring-2 focus:ring-[#D5B893]/20"
                    >

                    @error('password')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#25344F]">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Masukkan kembali password baru"
                        class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-[#25344F] outline-none transition focus:border-[#D5B893] focus:ring-2 focus:ring-[#D5B893]/20"
                    >
                </div>

                {{-- TOMBOL SIMPAN PASSWORD --}}
                <div class="flex justify-end border-t border-gray-100 pt-5">
                    <button
                        type="submit"
                        class="rounded-xl bg-[#25344F] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#344968]">
                        Perbarui Password
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection
