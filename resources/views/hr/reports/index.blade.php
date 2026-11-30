
@extends('layouts.public')

@section('title', 'Laporan Rekrutmen | HR')

@section('content')
@php
    $labels = [
        'total' => 'Total Pengajuan',
        'job' => 'Lamaran Kerja',
        'internship' => 'Pengajuan Magang',
        'pending' => 'Menunggu Review',
    ];

    $selectionLabels = [
        'in_selection' => 'Dalam Seleksi',
        'accepted' => 'Diterima',
        'rejected' => 'Tidak Diterima',
        'completed' => 'Selesai',
    ];

    $chartLabels = array_values($selectionLabels);

    $chartData = array_map(
        fn ($key) => (int) ($summary[$key] ?? 0),
        array_keys($selectionLabels)
    );
@endphp

<main class="min-h-screen bg-[#FFF9F0] px-5 py-10">
    <div class="mx-auto max-w-7xl">

        {{-- HEADER --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#632024]">
                    Human Resources
                </p>
                <h1 class="mt-2 text-3xl font-extrabold text-[#25344F]">
                    Laporan Rekrutmen
                </h1>
                <p class="mt-2 text-sm text-[#617891]">
                    Rekapitulasi berdasarkan data pengajuan aktual.
                </p>
            </div>

            <a href="{{ route('dashboard.hr') }}"
               class="rounded-xl border border-[#D5B893] bg-white px-5 py-3 text-sm font-bold text-[#25344F]">
                Kembali ke Dashboard
            </a>
        </div>

        {{-- FILTER LAPORAN --}}
        <section class="mt-7 rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
            <form method="GET"
                  action="{{ route('hr.reports.index') }}"
                  class="grid gap-3 md:grid-cols-4">

                <div>
                    <label class="mb-2 block text-xs font-bold text-[#25344F]">
                        Dari Tanggal
                    </label>
                    <input type="date"
                           name="start_date"
                           value="{{ request('start_date') }}"
                           class="w-full rounded-xl border border-[#D5B893] px-3 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-xs font-bold text-[#25344F]">
                        Sampai Tanggal
                    </label>
                    <input type="date"
                           name="end_date"
                           value="{{ request('end_date') }}"
                           class="w-full rounded-xl border border-[#D5B893] px-3 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-xs font-bold text-[#25344F]">
                        Jenis Pengajuan
                    </label>
                    <select name="type"
                            class="w-full rounded-xl border border-[#D5B893] px-3 py-3 text-sm">
                        <option value="">Semua Jenis</option>
                        <option value="job" @selected(request('type') === 'job')>
                            Lamaran Kerja
                        </option>
                        <option value="internship" @selected(request('type') === 'internship')>
                            Magang
                        </option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button class="flex-1 rounded-xl bg-[#25344F] px-4 py-3 text-sm font-bold text-white">
                        Terapkan
                    </button>

                    <a href="{{ route('hr.reports.index') }}"
                       class="rounded-xl border border-[#D5B893] px-4 py-3 text-sm font-bold text-[#25344F]">
                        Reset
                    </a>
                </div>
            </form>

            <div class="mt-4">
                <a href="{{ route('hr.reports.export', request()->query()) }}"
                   class="inline-flex rounded-xl bg-[#632024] px-5 py-3 text-sm font-bold text-white">
                    Unduh Laporan CSV
                </a>
            </div>
        </section>

        {{-- STATISTIK PENGAJUAN: 4 CARD --}}
        <section class="mt-7">
            <div class="mb-4">
                <h2 class="text-lg font-extrabold text-[#25344F]">
                    Statistik Pengajuan
                </h2>
                <p class="mt-1 text-sm text-[#617891]">
                    Ringkasan jumlah pengajuan berdasarkan jenis dan tahap awal.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($labels as $key => $label)
                    <div class="rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">
                        <p class="text-sm text-[#617891]">
                            {{ $label }}
                        </p>

                        <p class="mt-2 text-3xl font-extrabold text-[#25344F]">
                            {{ number_format($summary[$key] ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        
{{-- CHART HASIL SELEKSI --}}
<section class="mt-7 rounded-2xl border border-[#D5B893]/50 bg-white p-6 shadow-sm">

    <div class="mb-6">
        <h2 class="text-lg font-extrabold text-[#25344F]">
            Statistik Hasil Seleksi
        </h2>

        <p class="mt-1 text-sm text-[#617891]">
            Distribusi pengajuan berdasarkan status proses rekrutmen.
        </p>
    </div>

    <div class="grid items-center gap-8 lg:grid-cols-2">

        {{-- DIAGRAM DONAT --}}
        <div class="mx-auto w-full max-w-sm">
            <div class="relative h-72">
                <canvas id="recruitmentChart"></canvas>
            </div>
        </div>

        {{-- LEGENDA --}}
        <div class="space-y-4">

            @php
                $statusColors = [
                    'in_selection' => '#617891',
                    'accepted' => '#6F9E78',
                    'rejected' => '#B94A48',
                    'completed' => '#D5B893',
                ];

                $selectionLabels = [
                    'in_selection' => 'Dalam Seleksi',
                    'accepted' => 'Diterima',
                    'rejected' => 'Tidak Diterima',
                    'completed' => 'Selesai',
                ];
            @endphp

            @foreach($selectionLabels as $key => $label)

                <div class="flex items-center justify-between rounded-xl border border-[#D5B893]/30 p-4">

                    <div class="flex items-center gap-3">
                        <span class="h-3.5 w-3.5 rounded-full"
                              style="background-color: {{ $statusColors[$key] }}">
                        </span>

                        <span class="text-sm font-semibold text-[#25344F]">
                            {{ $label }}
                        </span>
                    </div>

                    <span class="text-xl font-extrabold text-[#25344F]">
                        {{ number_format($summary[$key] ?? 0, 0, ',', '.') }}
                    </span>

                </div>

            @endforeach

        </div>

    </div>

    {{-- TOTAL STATUS HASIL SELEKSI --}}
    <div class="mt-6 border-t border-[#D5B893]/30 pt-5">
        <p class="text-sm text-[#617891]">
            Total Pengajuan dalam Tahap Seleksi dan Hasil Akhir
        </p>

        <p class="mt-1 text-2xl font-extrabold text-[#25344F]">
            {{ number_format(
                $summary['in_selection']
                + $summary['accepted']
                + $summary['rejected']
                + $summary['completed'],
                0,
                ',',
                '.'
            ) }}
        </p>
    </div>

</section>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('recruitmentChart');

    if (!canvas) return;

    const chartLabels = @json($selectionChart['labels']);
    const chartData = @json($selectionChart['data']);

    // Jika semua nilai nol, tampilkan diagram placeholder.
    const hasData = chartData.some(value => value > 0);

    const displayData = hasData
        ? chartData
        : [1, 1, 1, 1];

    const chartColors = hasData
        ? ['#617891', '#6F9E78', '#B94A48', '#D5B893']
        : ['#E8EDF2', '#E8EDF2', '#E8EDF2', '#E8EDF2'];

    new Chart(canvas, {
        type: 'doughnut',

        data: {
            labels: chartLabels,

            datasets: [{
                data: displayData,
                backgroundColor: chartColors,
                borderColor: '#FFFFFF',
                borderWidth: 4,
                hoverOffset: hasData ? 8 : 0
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            cutout: '68%',

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    enabled: hasData,

                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' +
                                new Intl.NumberFormat('id-ID')
                                    .format(chartData[context.dataIndex]);
                        }
                    }
                }
            }
        }
    });

});
</script>


        {{-- RINCIAN PENGAJUAN --}}
        <section class="mt-7 overflow-hidden rounded-2xl border border-[#D5B893]/50 bg-white shadow-sm">

            <div class="border-b border-[#D5B893]/30 p-5">
                <h2 class="font-extrabold text-[#25344F]">
                    Rincian Pengajuan
                </h2>
                <p class="mt-1 text-xs text-[#617891]">
                    Data sesuai periode dan jenis yang dipilih.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-212.5 text-left text-sm">

                    <thead class="bg-[#25344F] text-white">
                        <tr>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Nama</th>
                            <th class="px-5 py-4">Jenis</th>
                            <th class="px-5 py-4">Posisi / Kategori</th>
                            <th class="px-5 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#D5B893]/30">
                        @forelse($applications as $application)
                            <tr>
                                <td class="px-5 py-4">
                                    {{ $application->submitted_at?->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-4 font-bold text-[#25344F]">
                                    {{ $application->full_name }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $application->application_type === 'job' ? 'Kerja' : 'Magang' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $application->jobDetail?->position
                                        ?? ($application->internshipDetail?->category === 'school'
                                            ? 'Magang SMA/SMK'
                                            : ($application->internshipDetail?->category === 'college'
                                                ? 'Magang Mahasiswa' : '-')) }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $application->status }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="px-5 py-12 text-center text-[#617891]">
                                    Tidak ada data pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="border-t border-[#D5B893]/30 p-5">
                {{ $applications->links() }}
            </div>

        </section>

        {{-- REKAPITULASI BULANAN --}}
        <section class="mt-7 rounded-2xl border border-[#D5B893]/50 bg-white p-5 shadow-sm">

            <h2 class="font-extrabold text-[#25344F]">
                Rekapitulasi Pengajuan per Bulan
            </h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-[#D5B893]/20 text-[#25344F]">
                        <tr>
                            <th class="px-4 py-3">Tahun</th>
                            <th class="px-4 py-3">Bulan</th>
                            <th class="px-4 py-3">Jumlah Pengajuan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#D5B893]/30">
                        @forelse($monthly as $row)
                            <tr>
                                <td class="px-4 py-3">
                                    {{ $row->year }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ \Carbon\Carbon::create($row->year, $row->month, 1)->translatedFormat('F') }}
                                </td>

                                <td class="px-4 py-3 font-bold">
                                    {{ $row->total }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3"
                                    class="px-4 py-6 text-center text-[#617891]">
                                    Belum ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>

    </div>
</main>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chartElement = document.getElementById('recruitmentChart');

    if (!chartElement) return;

    const chartLabels = @json($chartLabels);
    const chartData = @json($chartData);

    new Chart(chartElement, {
        type: 'doughnut',

        data: {
            labels: chartLabels,

            datasets: [{
                data: chartData,

                backgroundColor: [
                    '#617891',
                    '#6F9E78',
                    '#B94A48',
                    '#D5B893'
                ],

                borderColor: '#FFFFFF',
                borderWidth: 4,
                hoverOffset: 8
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            cutout: '68%',

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' +
                                new Intl.NumberFormat('id-ID').format(context.raw);
                        }
                    }
                }
            }
        }
    });

});
</script>

@endsection
