
@extends('layouts.admin')

@section('title', 'Executive Dashboard | PT Equityworld Futures')
@section('page-heading', 'Executive Dashboard')

@section('content')
<div class="min-h-screen bg-[#F7F1EB] px-6 py-10">
    <div class="mx-auto max-w-7xl">

        {{-- HEADER --}}
        <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-[#8A3545]">
                    Admin / Executive Dashboard
                </p>
                <h1 class="mt-2 font-['Manrope'] text-3xl font-extrabold text-[#632024]">
                    Executive Dashboard
                </h1>
                <p class="mt-2 text-sm text-[#617891]">
                    Ringkasan informasi operasional dan rekrutmen perusahaan.
                </p>
            </div>

            <a href="{{ route('dashboard.admin') }}"
                class="inline-flex items-center justify-center rounded-xl border border-[#D5B893] bg-white px-5 py-3 text-sm font-bold text-[#632024] transition hover:bg-[#D5B893]/20">
                Kembali ke Dashboard
            </a>
        </div>

        
        {{-- RINGKASAN KPI --}}
        <div class="mb-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

            @php
                $kpis = [
                    [
                        'label' => 'Total Pengajuan',
                        'value' => $totalApplications,
                        'filters' => [],
                    ],
                    [
                        'label' => 'Pengajuan Magang',
                        'value' => $internshipApplications,
                        'filters' => ['type' => 'internship'],
                    ],
                    [
                        'label' => 'Lamaran Pekerjaan',
                        'value' => $jobApplications,
                        'filters' => ['type' => 'job'],
                    ],
                    [
                        'label' => 'Pengajuan Diterima',
                        'value' => $acceptedApplications,
                        'filters' => ['status' => 'accepted'],
                    ],
                ];
            @endphp

            @foreach ($kpis as $kpi)
                <a href="{{ route('admin.executive-dashboard.applications', array_merge(
                    request()->only('period', 'date_from', 'date_to'),
                    $kpi['filters']
                )) }}"
                    class="block rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                    <p class="text-sm font-medium text-[#617891]">
                        {{ $kpi['label'] }}
                    </p>

                    <h2 class="mt-3 font-['Manrope'] text-3xl font-extrabold text-[#632024]">
                        {{ $kpi['value'] }}
                    </h2>

                    <p class="mt-2 text-xs font-semibold text-[#8A3545]">
                        Lihat detail →
                    </p>
                </a>
            @endforeach

        </div>

        {{-- KPI TINGKAT KINERJA REKRUTMEN --}}
       <section class="mb-8 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

           <div class="mb-5">
               <h2 class="text-lg font-bold text-[#632024]">
                   Indikator Kinerja Rekrutmen
               </h2>
               <p class="mt-1 text-sm text-[#617891]">
                   Persentase status pengajuan berdasarkan periode yang dipilih.
               </p>
           </div>

           <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

               <div class="rounded-xl bg-[#F7F1EB] p-5">
                   <p class="text-sm text-[#617891]">
                       Tingkat Penerimaan
                   </p>
                   <p class="mt-2 text-2xl font-extrabold text-[#632024]">
                       {{ number_format($acceptanceRate, 2) }}%
                   </p>
                   <p class="mt-1 text-xs text-[#617891]">
                       Pengajuan berstatus diterima.
                   </p>
               </div>

               <div class="rounded-xl bg-[#F7F1EB] p-5">
                   <p class="text-sm text-[#617891]">
                       Tingkat Penolakan
                   </p>
                   <p class="mt-2 text-2xl font-extrabold text-[#632024]">
                       {{ number_format($rejectionRate, 2) }}%
                   </p>
                   <p class="mt-1 text-xs text-[#617891]">
                       Pengajuan berstatus ditolak.
                   </p>
               </div>

               <div class="rounded-xl bg-[#F7F1EB] p-5">
                   <p class="text-sm text-[#617891]">
                       Pengajuan Dalam Proses
                   </p>
                   <p class="mt-2 text-2xl font-extrabold text-[#632024]">
                       {{ number_format($processingRate, 2) }}%
                   </p>
                   <p class="mt-1 text-xs text-[#617891]">
                       Menunggu dan dalam seleksi.
                   </p>
               </div>

           </div>
       </section>

                {{-- FILTER PERIODE --}}
                <section class="mb-8 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-lg font-bold text-[#632024]">
                            Filter Periode
                        </h2>
                        <p class="mt-1 text-sm text-[#617891]">
                            Pilih periode untuk melihat ringkasan data operasional.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('admin.executive-dashboard') }}"
                        class="flex flex-col gap-4">

                        <div class="flex flex-wrap items-end gap-4">
                            <div class="min-w-52">
                                <label for="period" class="mb-2 block text-sm font-semibold text-[#25344F]">
                                    Periode Data
                                </label>

                                <select id="period" name="period"
                                    onchange="document.getElementById('custom-dates').classList.toggle('hidden', this.value !== 'custom')"
                                    class="w-full rounded-xl border border-[#D5B893] px-4 py-3 text-sm text-[#25344F] focus:border-[#632024] focus:outline-none">
                                    <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Semua Periode</option>
                                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Bulan Ini</option>
                                    <option value="3months" {{ $period === '3months' ? 'selected' : '' }}>3 Bulan Terakhir</option>
                                    <option value="6months" {{ $period === '6months' ? 'selected' : '' }}>6 Bulan Terakhir</option>
                                    <option value="year" {{ $period === 'year' ? 'selected' : '' }}>Tahun Ini</option>
                                    <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Rentang Kustom</option>
                                </select>
                            </div>

                            <div id="custom-dates"
                                class="{{ $period === 'custom' ? '' : 'hidden' }} flex flex-wrap items-end gap-4">

                                <div>
                                    <label for="date_from" class="mb-2 block text-sm font-semibold text-[#25344F]">
                                        Dari Tanggal
                                    </label>
                                    <input type="date" id="date_from" name="date_from"
                                        value="{{ request('date_from') }}"
                                        class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm">
                                </div>

                                <div>
                                    <label for="date_to" class="mb-2 block text-sm font-semibold text-[#25344F]">
                                        Sampai Tanggal
                                    </label>
                                    <input type="date" id="date_to" name="date_to"
                                        value="{{ request('date_to') }}"
                                        class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm">
                                </div>
                            </div>

                            <button type="submit"
                                class="rounded-xl bg-[#632024] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#8A3545]">
                                Terapkan Filter
                            </button>

                            <a href="{{ route('admin.executive-dashboard') }}"
                                class="rounded-xl border border-[#D5B893] px-6 py-3 text-sm font-bold text-[#632024] transition hover:bg-[#F7F1EB]">
                                Reset
                            </a>
                        </div>
                    </form>

                    <div class="mt-4">
            <a href="{{ route('admin.executive-dashboard.export', request()->only('period', 'date_from', 'date_to')) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-[#632024] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#8A3545]">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 3v12m0 0l-4-4m4 4l4-4M5 17v3h14v-3" />
                </svg>

                Unduh Laporan Excel
            </a>
        </div>

            @if ($startDate && $endDate)
                <p class="mt-4 text-xs text-[#617891]">
                    Periode:
                    {{ $startDate->format('d M Y') }}
                    – {{ $endDate->format('d M Y') }}
                </p>
            @else
                <p class="mt-4 text-xs text-[#617891]">
                    Menampilkan seluruh data yang tersedia.
                </p>
            @endif

            <div class="mt-3 border-t border-[#D5B893]/30 pt-3">
               <p class="text-xs text-[#617891]">
                   Terakhir diperbarui melalui proses ETL:
                   <span class="font-semibold text-[#632024]">
                       {{ $lastProcessedAt
                           ? \Carbon\Carbon::parse($lastProcessedAt)->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                           : 'Belum ada proses ETL' }}
                   </span>
               </p>
           </div>
        </section>


        {{-- GRAFIK JENIS PENGAJUAN --}}
        <div class="mb-8 grid gap-6 lg:grid-cols-2">

            <section class="rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#632024]">
                    Perbandingan Jenis Pengajuan
                </h2>
                <p class="mb-5 mt-1 text-sm text-[#617891]">
                    Jumlah pengajuan magang dan pekerjaan.
                </p>

                <div class="space-y-5">
                    @php
                        $maxType = max($internshipApplications, $jobApplications, 1);
                    @endphp

                    @foreach ([
                        ['label' => 'Magang', 'value' => $internshipApplications, 'color' => '#632024'],
                        ['label' => 'Pekerjaan', 'value' => $jobApplications, 'color' => '#D5B893'],
                    ] as $item)
                        <div>
                            <div class="mb-2 flex justify-between text-sm">
                                <span class="font-semibold text-[#25344F]">{{ $item['label'] }}</span>
                                <span class="font-bold text-[#632024]">{{ $item['value'] }}</span>
                            </div>
                            <div class="h-3 overflow-hidden rounded-full bg-[#F7F1EB]">
                                <div class="h-full rounded-full"
                                    style="width: {{ ($item['value'] / $maxType) * 100 }}%; background-color: {{ $item['color'] }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>


            {{-- GRAFIK TREN PENGAJUAN BULANAN --}}
            <section class="mb-8 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#632024]">
                    Tren Pengajuan Bulanan
                </h2>
                <p class="mb-6 mt-1 text-sm text-[#617891]">
                    Perkembangan jumlah pengajuan magang dan pekerjaan berdasarkan bulan.
                </p>

                @php
                    $maxMonthly = max(
                        collect($monthlyTrend)->max('internship') ?? 0,
                        collect($monthlyTrend)->max('job') ?? 0,
                        1
                    );
                @endphp

                <div class="space-y-6">
                    
                    @forelse ($monthlyTrend as $item)
                        @php
                            $monthNumber = \Carbon\Carbon::createFromFormat('M Y', $item['month'])->month;
                            $yearNumber = \Carbon\Carbon::createFromFormat('M Y', $item['month'])->year;

                            $monthFilters = array_merge(
                                request()->only('period', 'date_from', 'date_to'),
                                [
                                    'month' => $monthNumber,
                                    'year' => $yearNumber,
                                ]
                            );
                        @endphp

                        <div>
                            <p class="mb-3 text-sm font-bold text-[#25344F]">
                                {{ $item['month'] }}
                            </p>

                            <div class="space-y-3">
                                {{-- MAGANG --}}
                                <div>
                                    <div class="mb-1 flex justify-between text-xs">
                                        <span class="text-[#617891]">Magang</span>

                                        <a href="{{ route('admin.executive-dashboard.applications', array_merge($monthFilters, ['type' => 'internship'])) }}"
                                            class="font-bold text-[#632024] hover:underline">
                                            {{ $item['internship'] }} · Lihat detail
                                        </a>
                                    </div>

                                    <div class="h-3 overflow-hidden rounded-full bg-[#F7F1EB]">
                                        <div class="h-full rounded-full bg-[#632024]"
                                            style="width: {{ ($item['internship'] / $maxMonthly) * 100 }}%">
                                        </div>
                                    </div>
                                </div>

                                {{-- PEKERJAAN --}}
                                <div>
                                    <div class="mb-1 flex justify-between text-xs">
                                        <span class="text-[#617891]">Pekerjaan</span>

                                        <a href="{{ route('admin.executive-dashboard.applications', array_merge($monthFilters, ['type' => 'job'])) }}"
                                            class="font-bold text-[#632024] hover:underline">
                                            {{ $item['job'] }} · Lihat detail
                                        </a>
                                    </div>

                                    <div class="h-3 overflow-hidden rounded-full bg-[#F7F1EB]">
                                        <div class="h-full rounded-full bg-[#D5B893]"
                                            style="width: {{ ($item['job'] / $maxMonthly) * 100 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @empty
                        <p class="py-6 text-center text-sm text-[#617891]">
                            Belum ada data pengajuan pada periode ini.
                        </p>
                    @endforelse
                </div>

                <div class="mt-6 flex flex-wrap gap-5 border-t border-[#D5B893]/20 pt-4">
                    <div class="flex items-center gap-2 text-xs text-[#617891]">
                        <span class="h-3 w-3 rounded-sm bg-[#632024]"></span>
                        Pengajuan Magang
                    </div>
                    <div class="flex items-center gap-2 text-xs text-[#617891]">
                        <span class="h-3 w-3 rounded-sm bg-[#D5B893]"></span>
                        Lamaran Pekerjaan
                    </div>
                </div>
            </section>


            
            {{-- STATUS PENGAJUAN --}}
            <section class="rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#632024]">
                    Status Pengajuan
                </h2>
                <p class="mb-5 mt-1 text-sm text-[#617891]">
                    Distribusi pengajuan berdasarkan status.
                </p>

                @php
                    $statuses = [
                        ['label' => 'Menunggu', 'value' => $pendingApplications, 'status' => 'pending'],
                        ['label' => 'Dalam Seleksi', 'value' => $inSelectionApplications, 'status' => 'in_selection'],
                        ['label' => 'Diterima', 'value' => $acceptedApplications, 'status' => 'accepted'],
                        ['label' => 'Ditolak', 'value' => $rejectedApplications, 'status' => 'rejected'],
                        ['label' => 'Selesai', 'value' => $completedApplications, 'status' => 'completed'],
                    ];

                    $detailParams = request()->only([
                        'period',
                        'date_from',
                        'date_to',
                    ]);
                @endphp

                <div class="space-y-4">
                    @foreach ($statuses as $item)
                        <a href="{{ route('admin.executive-dashboard.applications', array_merge($detailParams, ['status' => $item['status']])) }}"
                            class="flex items-center justify-between border-b border-[#D5B893]/20 pb-3 transition hover:text-[#8A3545]">

                            <span class="text-sm text-[#617891] hover:text-[#8A3545]">
                                {{ $item['label'] }}
                                <span class="ml-1 text-xs">Lihat detail →</span>
                            </span>

                            <span class="font-bold text-[#25344F]">
                                {{ $item['value'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>


        </div>

        {{-- LOWONGAN --}}
        <section class="rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#632024]">
            Ringkasan Lowongan Pekerjaan
            </h2>
            <p class="mb-5 mt-1 text-sm text-[#617891]">
                Jumlah lowongan yang dibuat pada periode terpilih berdasarkan statusnya.
            </p>

            <div class="grid gap-5 sm:grid-cols-3">
                <div class="rounded-xl bg-[#F7F1EB] p-5">
                    <p class="text-sm text-[#617891]">Lowongan Dibuat</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#632024]">
                        {{ $totalVacancies }}
                    </p>
                </div>

                <div class="rounded-xl bg-green-50 p-5">
                    <p class="text-sm text-green-700">Status Dibuka</p>
                    <p class="mt-2 text-2xl font-extrabold text-green-800">
                        {{ $openVacancies }}
                    </p>
                </div>

                <div class="rounded-xl bg-[#632024]/5 p-5">
                    <p class="text-sm text-[#632024]">Status Ditutup</p>
                    <p class="mt-2 text-2xl font-extrabold text-[#632024]">
                        {{ $closedVacancies }}
                    </p>
                </div>
            </div>
        </section>


        {{-- WHAT-IF ANALYSIS --}}
        <section class="mt-8 rounded-2xl border border-[#EAD9C5] bg-white p-6 shadow-sm">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-[#632024]">
                    Simulasi Skenario Rekrutmen
                </h2>

                <p class="mt-1 text-sm text-[#617891]">
                    Simulasikan perubahan jumlah pengajuan dan target penerimaan
                    untuk membantu perencanaan rekrutmen.
                </p>
            </div>

            {{-- FORM SIMULASI --}}
            <form method="GET" action="{{ route('admin.executive-dashboard') }}"
                class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Mempertahankan filter periode --}}
                <input type="hidden" name="period" value="{{ $period }}">

                @if(request('date_from'))
                    <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                @endif

                @if(request('date_to'))
                    <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                @endif

                {{-- KENAIKAN PENGAJUAN --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#292323]">
                        Persentase Kenaikan Pengajuan (%)
                    </label>

                    <input
                        type="number"
                        name="growth_rate"
                        min="0"
                        max="500"
                        step="1"
                        value="{{ request('growth_rate', 0) }}"
                        required
                        class="w-full rounded-xl border border-[#EAD9C5] px-4 py-3 text-sm focus:border-[#632024] focus:outline-none focus:ring-1 focus:ring-[#632024]"
                    >

                    @error('growth_rate')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-[#617891]">
                        Masukkan kenaikan jumlah pengajuan, maksimal 500%.
                    </p>
                </div>

                {{-- TARGET PENERIMAAN --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-[#292323]">
                        Target Tingkat Penerimaan (%)
                    </label>

                    <input
                        type="number"
                        name="target_acceptance_rate"
                        min="0"
                        max="100"
                        step="1"
                        value="{{ request('target_acceptance_rate', 0) }}"
                        required
                        class="w-full rounded-xl border border-[#EAD9C5] px-4 py-3 text-sm focus:border-[#632024] focus:outline-none focus:ring-1 focus:ring-[#632024]"
                    >

                    @error('target_acceptance_rate')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-[#617891]">
                        Target persentase pelamar yang akan diterima.
                    </p>
                </div>

                <div class="md:col-span-2 flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="rounded-xl bg-[#632024] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#8A3545]"
                    >
                        Jalankan Simulasi
                    </button>

                    <a
                        href="{{ route('admin.executive-dashboard', request()->only('period', 'date_from', 'date_to')) }}"
                        class="rounded-xl border border-[#EAD9C5] px-6 py-3 text-sm font-semibold text-[#632024] transition hover:bg-[#F7F1EB]"
                    >
                        Reset Simulasi
                    </a>
                </div>
            </form>

            {{-- HASIL SIMULASI --}}
            <div class="mt-8 border-t border-[#EAD9C5] pt-6">

                <h3 class="mb-4 font-bold text-[#632024]">
                    Hasil Simulasi
                </h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    {{-- ESTIMASI PENGAJUAN --}}
                    <div class="rounded-xl bg-[#F7F1EB] p-5">
                        <p class="text-sm text-[#617891]">
                            Estimasi Total Pengajuan
                        </p>

                        <p class="mt-2 text-3xl font-bold text-[#632024]">
                            {{ number_format($projectedApplications) }}
                        </p>
                    </div>

                    {{-- ESTIMASI DITERIMA --}}
                    <div class="rounded-xl bg-[#F7F1EB] p-5">
                        <p class="text-sm text-[#617891]">
                            Estimasi Pelamar Diterima
                        </p>

                        <p class="mt-2 text-3xl font-bold text-[#632024]">
                            {{ number_format($projectedAccepted) }}
                        </p>
                    </div>

                    {{-- TINGKAT PENERIMAAN AKTUAL --}}
                    <div class="rounded-xl border border-[#EAD9C5] p-5">
                        <p class="text-sm text-[#617891]">
                            Tingkat Penerimaan Aktual
                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#292323]">
                            {{ $actualAcceptanceRate }}%
                        </p>
                    </div>

                    {{-- TARGET PENERIMAAN --}}
                    <div class="rounded-xl border border-[#EAD9C5] p-5">
                        <p class="text-sm text-[#617891]">
                            Target Tingkat Penerimaan
                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#292323]">
                            {{ $targetAcceptanceRate }}%
                        </p>
                    </div>

                    {{-- TOTAL PENGAJUAN AKTUAL --}}
                    <div class="rounded-xl border border-[#EAD9C5] p-5">
                        <p class="text-sm text-[#617891]">
                            Total Pengajuan Aktual
                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#292323]">
                            {{ number_format($totalApplications) }}
                        </p>
                    </div>

                    {{-- PELAMAR DITERIMA AKTUAL --}}
                    <div class="rounded-xl border border-[#EAD9C5] p-5">
                        <p class="text-sm text-[#617891]">
                            Pelamar Diterima Aktual
                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#292323]">
                            {{ number_format($acceptedApplications) }}
                        </p>
                    </div>

                </div>

                {{-- PERUBAHAN HASIL SIMULASI --}}
                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-xl border border-[#EAD9C5] p-5">
                        <p class="text-sm text-[#617891]">
                            Perubahan Jumlah Pengajuan
                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#632024]">
                            {{ $applicationIncrease > 0 ? '+' : '' }}{{ number_format($applicationIncrease) }}
                        </p>

                        <p class="mt-1 text-xs text-[#617891]">
                            Dibandingkan jumlah pengajuan aktual.
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#EAD9C5] p-5">
                        <p class="text-sm text-[#617891]">
                            Perubahan Estimasi Penerimaan
                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#632024]">
                            {{ $acceptedIncrease > 0 ? '+' : '' }}{{ number_format($acceptedIncrease) }}
                        </p>

                        <p class="mt-1 text-xs text-[#617891]">
                            Dibandingkan jumlah pelamar diterima aktual.
                        </p>
                    </div>

                </div>


                {{-- GRAFIK PERBANDINGAN AKTUAL DAN SIMULASI --}}
                <div class="mt-6 rounded-xl border border-[#EAD9C5] p-5">

                    <h3 class="mb-2 font-bold text-[#632024]">
                        Perbandingan Aktual dan Simulasi
                    </h3>

                    <p class="mb-6 text-sm text-[#617891]">
                        Perbandingan jumlah pengajuan dan pelamar diterima.
                    </p>

                    @php
                        $maxComparison = max(
                            $totalApplications,
                            $projectedApplications,
                            $acceptedApplications,
                            $projectedAccepted,
                            1
                        );
                    @endphp

                    {{-- TOTAL PENGAJUAN --}}
                    <div class="mb-6">
                        <p class="mb-3 text-sm font-semibold text-[#292323]">
                            Total Pengajuan
                        </p>

                        <div class="space-y-3">

                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-[#617891]">Aktual</span>
                                    <span class="font-bold text-[#632024]">
                                        {{ $totalApplications }}
                                    </span>
                                </div>

                                <div class="h-3 overflow-hidden rounded-full bg-[#F7F1EB]">
                                    <div class="h-full rounded-full bg-[#632024]"
                                        style="width: {{ ($totalApplications / $maxComparison) * 100 }}%">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-[#617891]">Simulasi</span>
                                    <span class="font-bold text-[#8A3545]">
                                        {{ $projectedApplications }}
                                    </span>
                                </div>

                                <div class="h-3 overflow-hidden rounded-full bg-[#F7F1EB]">
                                    <div class="h-full rounded-full bg-[#D5B98C]"
                                        style="width: {{ ($projectedApplications / $maxComparison) * 100 }}%">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- PELAMAR DITERIMA --}}
                    <div>
                        <p class="mb-3 text-sm font-semibold text-[#292323]">
                            Pelamar Diterima
                        </p>

                        <div class="space-y-3">

                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-[#617891]">Aktual</span>
                                    <span class="font-bold text-[#632024]">
                                        {{ $acceptedApplications }}
                                    </span>
                                </div>

                                <div class="h-3 overflow-hidden rounded-full bg-[#F7F1EB]">
                                    <div class="h-full rounded-full bg-[#632024]"
                                        style="width: {{ ($acceptedApplications / $maxComparison) * 100 }}%">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="mb-1 flex justify-between text-xs">
                                    <span class="text-[#617891]">Simulasi</span>
                                    <span class="font-bold text-[#8A3545]">
                                        {{ $projectedAccepted }}
                                    </span>
                                </div>

                                <div class="h-3 overflow-hidden rounded-full bg-[#F7F1EB]">
                                    <div class="h-full rounded-full bg-[#D5B98C]"
                                        style="width: {{ ($projectedAccepted / $maxComparison) * 100 }}%">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- LEGENDA --}}
                    <div class="mt-5 flex flex-wrap gap-5 border-t border-[#EAD9C5] pt-4">
                        <div class="flex items-center gap-2 text-xs text-[#617891]">
                            <span class="h-3 w-3 rounded-sm bg-[#632024]"></span>
                            Aktual
                        </div>

                        <div class="flex items-center gap-2 text-xs text-[#617891]">
                            <span class="h-3 w-3 rounded-sm bg-[#D5B98C]"></span>
                            Simulasi
                        </div>
                    </div>

                </div>


                <p class="mt-5 rounded-xl bg-[#F7F1EB] p-4 text-xs leading-relaxed text-[#617891]">
                    Catatan: Hasil simulasi merupakan estimasi berdasarkan data aktual
                    dan asumsi persentase yang dimasukkan. Hasil ini bukan prediksi
                    pasti dan tidak mengubah data pengajuan dalam database.
                </p>

            </div>
        </section>

    </div>
</div>
@endsection
