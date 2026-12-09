<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 36px 40px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            line-height: 1.45;
            color: #1E293B;
            margin: 0;
            padding: 0;
        }
        h1, h2, h3, p {
            margin: 0;
            padding: 0;
        }

        /* Header */
        .header {
            background-color: #1B2A4A;
            color: #FFFFFF;
            padding: 20px 24px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }
        .header .sub {
            font-size: 10px;
            color: #CBD5E1;
            margin-bottom: 3px;
        }
        .header .periode {
            font-size: 10.5px;
            color: #FFFFFF;
            font-weight: bold;
            margin-top: 4px;
        }

        /* Summary Cards (3x2 Grid via Table for DomPDF) */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }
        .summary-table td.card-cell {
            width: 32%;
            padding: 0;
            vertical-align: top;
        }
        .summary-table td.spacer-cell {
            width: 2%;
            padding: 0;
        }
        .summary-table tr.row-gap td {
            height: 10px;
            padding: 0;
        }
        .summary-box {
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            background-color: #F8FAFC;
            padding: 11px 14px;
        }
        .summary-box .label {
            font-size: 9.5px;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 5px;
        }
        .summary-box .value {
            font-size: 13.5px;
            font-weight: bold;
        }
        .green  { color: #059669; }
        .red    { color: #DC2626; }
        .blue   { color: #2563EB; }
        .slate  { color: #334155; }

        /* Section Title */
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1B2A4A;
            margin: 18px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 2px solid #1B2A4A;
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background-color: #1B2A4A;
            color: #FFFFFF;
            border: 1px solid #1B2A4A;
            padding: 9px 12px;
            text-align: left;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .data-table td {
            border: 1px solid #E2E8F0;
            padding: 8px 12px;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) td {
            background-color: #F8FAFC;
        }

        .text-left   { text-align: left !important; }
        .text-center { text-align: center !important; }
        .text-right  { text-align: right !important; }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 9.5px;
            font-weight: bold;
        }
        .badge-green  { background-color: #D1FAE5; color: #059669; }
        .badge-red    { background-color: #FEE2E2; color: #DC2626; }
        .badge-orange { background-color: #FEF3C7; color: #D97706; }

        /* Footer */
        .footer {
            margin-top: 26px;
            padding-top: 10px;
            border-top: 1px solid #E2E8F0;
            text-align: right;
            font-size: 9.5px;
            color: #64748B;
        }
    </style>
</head>
<body>
    @php
        $persenLunas = $tagihan->count() > 0 ? round(($totalLunas / $tagihan->count()) * 100) : 0;
        $sisaTarget  = max(0, $totalTarget - $totalTerkumpul);
    @endphp

    <div class="header">
        <h1>LAPORAN IURAN — {{ strtoupper($iuran->nama_iuran) }}</h1>
        <p class="sub">RT 04 · Kelurahan Dukuh · Kecamatan Lembeyan · Kabupaten Magetan</p>
        <p class="periode">
            Nominal: Rp {{ number_format($iuran->nominal, 0, ',', '.') }} / warga &nbsp;·&nbsp;
            Batas Pembayaran: {{ $iuran->deadline->locale('id')->translatedFormat('d F Y') }} &nbsp;·&nbsp;
            Status: {{ ucfirst($iuran->status) }}
        </p>
    </div>

    <table class="summary-table">
        <tr>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Total Warga Ditagih</div>
                    <div class="value blue">{{ $tagihan->count() }} warga</div>
                </div>
            </td>
            <td class="spacer-cell"></td>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Sudah Lunas</div>
                    <div class="value green">{{ $totalLunas }} warga ({{ $persenLunas }}%)</div>
                </div>
            </td>
            <td class="spacer-cell"></td>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Belum Lunas</div>
                    <div class="value red">{{ $totalBelum }} warga</div>
                </div>
            </td>
        </tr>
        <tr class="row-gap"><td colspan="5"></td></tr>
        <tr>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Dana Terkumpul</div>
                    <div class="value green">Rp {{ number_format($totalTerkumpul, 0, ',', '.') }}</div>
                </div>
            </td>
            <td class="spacer-cell"></td>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Target Dana</div>
                    <div class="value blue">Rp {{ number_format($totalTarget, 0, ',', '.') }}</div>
                </div>
            </td>
            <td class="spacer-cell"></td>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Sisa Target</div>
                    <div class="value slate">Rp {{ number_format($sisaTarget, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Daftar Pembayaran Warga</div>
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 8%;">No</th>
                <th style="width: 42%;">Nama Warga</th>
                <th class="text-center" style="width: 12%;">No. RT</th>
                <th class="text-right" style="width: 20%;">Nominal</th>
                <th class="text-center" style="width: 18%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tagihan as $i => $t)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $t->warga->nama_lengkap }}</td>
                <td class="text-center">{{ $t->warga->no_rt }}</td>
                <td class="text-right">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($t->status === 'lunas')
                        <span class="badge badge-green">Lunas</span>
                    @elseif($t->status === 'menunggu')
                        <span class="badge badge-orange">Menunggu</span>
                    @else
                        <span class="badge badge-red">Belum Bayar</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Digenerate otomatis pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} oleh {{ auth()->user()->nama_lengkap }}
    </div>
</body>
</html>