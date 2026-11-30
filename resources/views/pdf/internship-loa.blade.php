
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Surat Keterangan Magang - PT Equityworld Futures</title>

    <style>
        @page {
            margin: 35px 45px 40px 45px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            line-height: 1.6;
            color: #111;
        }

        .header {
            text-align: right;
            margin-bottom: 30px;
        }

        .tagline {
            font-style: italic;
            font-weight: bold;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            text-decoration: underline;
            margin-bottom: 22px;
        }

        .number {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        th, td {
            border: 1px solid #222;
            padding: 7px;
        }

        th {
            text-align: center;
        }

        /* TANDA TANGAN */
        .signature {
            text-align: right;
            margin-top: 45px;
            page-break-inside: avoid;
        }

        .signature-space {
            height: 65px;
            width: 100%;
            text-align: right;
        }

        .signature-image {
            display: block;
            width: 180px;
            height: 70px;
            margin: 2px auto;
        }

        .signature-name {
            display: block;
            font-weight: bold;
        }

        .footer {
            border-top: 1px solid #777;
            margin-top: 40px;
        }
    </style>
</head>

<body>

@php
    $signaturePath = public_path('images/ttd.png');

    $signatureImage = file_exists($signaturePath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($signaturePath))
        : null;
@endphp

    {{-- HEADER PERUSAHAAN --}}
    <div class="header">

        <img
            src="{{ public_path('ewf-logo.png') }}"
            alt="Logo PT Equityworld Futures"
            style="width: 120px; height: auto; display: block; margin-left: auto;"
        >

        <br>

        <span class="tagline">Strive For Solid Future</span>

    </div>

    {{-- JUDUL SURAT --}}
    <div class="title">
        SURAT KETERANGAN MAGANG
    </div>

    <div class="number">
        Nomor: {{ $data['document_number'] }}
    </div>

    <p>Menyatakan bahwa:</p>

    {{-- IDENTITAS PESERTA --}}
    <table>
        <thead>
            @if($data['category'] === 'college')
                <tr>
                    <th>NPM/NIM</th>
                    <th>NAMA</th>
                    <th>PRODI</th>
                </tr>
            @else
                <tr>
                    <th>NIS/NISN</th>
                    <th>NAMA</th>
                    <th>JURUSAN</th>
                </tr>
            @endif
        </thead>

        <tbody>
            <tr>
                <td>
                    {{ $data['category'] === 'college'
                        ? ($data['student_identification_number'] ?? '-')
                        : ($data['school_identification_number'] ?? '-') }}
                </td>

                <td>{{ $data['full_name'] }}</td>

                <td>
                    {{ $data['category'] === 'college'
                        ? ($data['study_program'] ?? '-')
                        : ($data['school_major'] ?? '-') }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- KETERANGAN PESERTA --}}
    @if($data['category'] === 'college')
        <p>
            Peserta dari {{ $data['faculty'] ?? '-' }},
            {{ $data['university_name'] ?? '-' }},
            dinyatakan diterima untuk melaksanakan kegiatan magang
            di PT Equityworld Futures pada periode
            <strong>
                {{ \Carbon\Carbon::parse($data['start_date'])->locale('id')->translatedFormat('j F Y') }}
                -
                {{ \Carbon\Carbon::parse($data['end_date'])->locale('id')->translatedFormat('j F Y') }}
            </strong>.
        </p>
    @else
        <p>
            Peserta dari {{ $data['school_name'] ?? '-' }}
            dinyatakan diterima untuk melaksanakan kegiatan magang
            di PT Equityworld Futures pada periode
            <strong>
                {{ \Carbon\Carbon::parse($data['start_date'])->locale('id')->translatedFormat('j F Y') }}
                -
                {{ \Carbon\Carbon::parse($data['end_date'])->locale('id')->translatedFormat('j F Y') }}
            </strong>.
        </p>
    @endif

    <p>
        Bidang magang:
        <strong>{{ $data['internship_field'] }}</strong>
    </p>

    <p>
        Jadwal kegiatan magang mengikuti ketentuan dan jadwal
        yang berlaku di perusahaan.
    </p>

    <p>
        Demikian surat keterangan ini diterbitkan sebagai
        keterangan penerimaan peserta magang.
    </p>

    {{-- TANDA TANGAN --}}
    <div class="signature">

        Surabaya,
        {{ \Carbon\Carbon::parse($data['issued_at'])->locale('id')->translatedFormat('j F Y') }}

        <br>
        SUPERVISOR MAGANG
        <br>
        PT EQUITYWORLD FUTURES

        <div class="signature-space">

            @if($signatureImage)
                <img
                    src="{{ $signatureImage }}"
                    alt="Tanda tangan mentor magang"
                    class="signature-image"
                >
            @endif

        </div>

        <strong class="signature-name">Firsa Setiawan</strong>

    </div>

    <div class="footer"></div>

</body>
</html>
