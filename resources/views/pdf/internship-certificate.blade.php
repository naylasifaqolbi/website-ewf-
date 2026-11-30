
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Magang - PT Equityworld Futures</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            font-family: "DejaVu Sans", sans-serif;
            color: #111820;
            background: #ffffff;
        }

        .certificate {
            position: relative;
            width: 297mm;
            height: 210mm;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: #ffffff;
            page-break-inside: avoid;
            page-break-after: avoid;
        }

        /* BINGKAI LUAR */
        .outer-border {
            position: absolute;
            top: 5mm;
            left: 5mm;
            right: 5mm;
            bottom: 5mm;
            border: 6px solid #d99b24;
            z-index: 1;
        }

        /* BINGKAI DALAM */
        .inner-border {
            position: absolute;
            top: 9mm;
            left: 9mm;
            right: 9mm;
            bottom: 9mm;
            border: 2px solid #f3d28b;
            z-index: 1;
        }

        /* DEKORASI ATAS */
        .top-decoration {
            position: absolute;
            top: 5mm;
            left: 5mm;
            right: 5mm;
            height: 4mm;
            background: #f36d21;
            z-index: 2;
        }

        .top-gold {
            position: absolute;
            top: 9mm;
            left: 5mm;
            right: 5mm;
            height: 1.5mm;
            background: #d99b24;
            z-index: 2;
        }

        /* DEKORASI BAWAH */
        .bottom-decoration {
            position: absolute;
            bottom: 5mm;
            left: 5mm;
            right: 5mm;
            height: 4mm;
            background: #f36d21;
            z-index: 2;
        }

        .bottom-gold {
            position: absolute;
            bottom: 9mm;
            left: 5mm;
            right: 5mm;
            height: 1.5mm;
            background: #d99b24;
            z-index: 2;
        }

        /* KONTEN */
        .content {
            position: absolute;
            top: 17mm;
            left: 20mm;
            right: 20mm;
            width: auto;
            padding: 0;
            z-index: 3;
            text-align: center;
        }

        /* HEADER SERTIFIKAT */
        .header-wrapper {
            position: relative;
            width: 100%;
            height: 34mm;
            margin: 0 auto;
            text-align: center;
        }

        .header-logo {
            position: absolute;
            left: 45mm;
            top: 9mm;
            width: 23mm;
            text-align: center;
            z-index: 4;
        }

        .header-logo img {
            display: block;
            width: 23mm;
            height: auto;
            margin: 0 auto;
        }

        .header-text {
            position: relative;
            width: 100%;
            text-align: center;
            margin: 0 auto;
        }

        .company {
            margin-top: 0;
            font-family: "DejaVu Serif", serif;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: 1px;
            line-height: 1.3;
            color: #111820;
            white-space: nowrap;
        }

        .company span {
            color: #f36d21;
        }

        .certificate-title {
            margin-top: 6px;
            font-family: "DejaVu Serif", serif;
            font-size: 29px;
            font-weight: bold;
            letter-spacing: 3px;
            line-height: 1.3;
            color: #111820;
            white-space: nowrap;
        }

        .subtitle {
            margin-top: 3px;
            font-size: 10px;
            letter-spacing: 2px;
            color: #9b6924;
            white-space: nowrap;
        }

        /* ORNAMEN */
        .ornament {
            width: 240px;
            height: 3px;
            margin: 13px auto 12px;
            background: #ed762d;
        }

        /* NAMA PESERTA */
        .given-to {
            margin-top: 5px;
            font-size: 14px;
        }

        .name {
            display: block;
            width: 75%;
            margin: 9px auto 10px;
            padding-bottom: 7px;
            border-bottom: 2px solid #e5a16e;
            font-family: "DejaVu Serif", serif;
            font-size: 27px;
            font-weight: bold;
            line-height: 1.3;
            color: #632024;
        }

        /* DESKRIPSI */
        .description {
            margin-top: 8px;
            font-size: 12px;
            line-height: 1.5;
        }

        .company-highlight {
            margin-top: 5px;
            font-family: "DejaVu Serif", serif;
            font-size: 19px;
            font-weight: bold;
            line-height: 1.4;
            color: #111820;
        }

        /* PERIODE MAGANG */
        .period-wrapper {
            width: 420px;
            margin: 12px auto 0;
            padding: 9px 15px 10px;
            border: 2px solid #cba36c;
            border-radius: 8px;
            page-break-inside: avoid;
        }

        .period-label {
            display: inline-block;
            background: #f36d21;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            padding: 6px 25px;
            border-radius: 6px;
            margin-bottom: 6px;
        }

        .period-date {
            font-size: 14px;
            font-weight: bold;
            line-height: 1.5;
            color: #25344f;
        }

        .field {
            margin-top: 5px;
            font-size: 11px;
            line-height: 1.5;
            color: #6f4d38;
        }

        /* TANDA TANGAN */
        .signature {
            width: 100%;
            margin-top: 13px;
            text-align: center;
            page-break-inside: avoid;
        }

        .signature-title {
            font-size: 12px;
            font-weight: bold;
            line-height: 1.5;
        }

        .signature-space {
            height: 48px;
            text-align: center;
        }

        .signature-image {
            display: block;
            width: 180px;
            height: 80px;
            margin: 2px auto 0;
        }

        .signature-line {
            width: 200px;
            margin: 0 auto;
            border-bottom: 1px solid #333333;
        }

        .supervisor-name {
            margin-top: 5px;
            font-size: 12px;
            font-weight: bold;
            line-height: 1.4;
        }

        /* NOMOR SERTIFIKAT */
        .document-number {
            position: absolute;
            bottom: 12mm;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            line-height: 1.4;
            color: #6f4d38;
            z-index: 3;
        }
    </style>
</head>

<body>

@php
    $startDate = \Carbon\Carbon::parse($data['start_date'])
        ->locale('id')
        ->translatedFormat('j F Y');

    $endDate = \Carbon\Carbon::parse($data['end_date'])
        ->locale('id')
        ->translatedFormat('j F Y');

    $issuedDate = \Carbon\Carbon::parse($data['issued_at'] ?? now())
        ->locale('id')
        ->translatedFormat('j F Y');

    $signaturePath = public_path('images/ttd.png');

    $signatureImage = file_exists($signaturePath)
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($signaturePath))
        : null;
@endphp

<div class="certificate">

    <div class="outer-border"></div>
    <div class="inner-border"></div>

    <div class="top-decoration"></div>
    <div class="top-gold"></div>

    <div class="bottom-decoration"></div>
    <div class="bottom-gold"></div>

    <div class="content">

        {{-- HEADER LOGO DAN TULISAN --}}
        <div class="header-wrapper">

            <div class="header-logo">
                <img
                    src="{{ public_path('ewf-logo.png') }}"
                    alt="Logo PT Equityworld Futures"
                >
            </div>

            <div class="header-text">

                <div class="company">
                    PT EQUITYWORLD <span>FUTURES</span>
                </div>

                <div class="certificate-title">
                    SERTIFIKAT MAGANG
                </div>

                <div class="subtitle">
                    CERTIFICATE OF INTERNSHIP COMPLETION
                </div>

            </div>

        </div>

        <div class="ornament"></div>

        {{-- NAMA PESERTA --}}
        <div class="given-to">
            Diberikan kepada:
        </div>

        <div class="name">
            {{ $data['full_name'] }}
        </div>

        {{-- KETERANGAN MAGANG --}}
        <div class="description">
            Telah mengikuti dan menyelesaikan Program Magang di
        </div>

        <div class="company-highlight">
            PT EQUITYWORLD FUTURES
        </div>

        {{-- PERIODE MAGANG --}}
        <div class="period-wrapper">

            <div class="period-label">
                Periode Magang
            </div>

            <div class="period-date">
                {{ $startDate }} - {{ $endDate }}
            </div>

            <div class="field">
                Bidang Magang: {{ $data['internship_field'] }}
            </div>

        </div>

        {{-- TANDA TANGAN --}}
        <div class="signature">

            <div class="signature-title">
                {{ 'Surabaya, ' . $issuedDate }}
                <br>
                MENTOR MAGANG
                <br>
                PT EQUITYWORLD FUTURES
            </div>

            <div class="signature-space">
                @if($signatureImage)
                    <img
                        src="{{ $signatureImage }}"
                        alt="Tanda tangan mentor magang"
                        class="signature-image"
                    >
                @endif
            </div>

            <div class="signature-line"></div>

            <div class="supervisor-name">
                Firsa Setiawan
            </div>

        </div>

    </div>

    <div class="document-number">
        Nomor Sertifikat: {{ $data['document_number'] }}
    </div>

</div>

</body>
</html>
