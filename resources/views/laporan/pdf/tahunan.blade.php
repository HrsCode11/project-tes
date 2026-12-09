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

        /* Summary Cards */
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
        .summary-box {
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            background-color: #F8FAFC;
            padding: 12px 14px;
        }
        .summary-box .label {
            font-size: 9.5px;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
        }
        .summary-box .value {
            font-size: 14px;
            font-weight: bold;
        }
        .green { color: #059669; }
        .red   { color: #DC2626; }
        .blue  { color: #2563EB; }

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
            padding: 9px 10px;
            text-align: left;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .data-table td {
            border: 1px solid #E2E8F0;
            padding: 8px 10px;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) td {
            background-color: #F8FAFC;
        }
        .data-table tr.total-row td {
            background-color: #1B2A4A;
            color: #FFFFFF;
            border-color: #1B2A4A;
            font-weight: bold;
            padding: 10px;
        }

        .text-left   { text-align: left !important; }
        .text-center { text-align: center !important; }
        .text-right  { text-align: right !important; }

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
    <div class="header">
        <h1>LAPORAN KEUANGAN TAHUNAN</h1>
        <p class="sub">RT 04 · Kelurahan Dukuh · Kecamatan Lembeyan · Kabupaten Magetan</p>
        <p class="periode">Tahun Anggaran: {{ $tahun }}</p>
    </div>

    <table class="summary-table">
        <tr>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Total Pemasukan {{ $tahun }}</div>
                    <div class="value green">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </td>
            <td class="spacer-cell"></td>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Total Pengeluaran {{ $tahun }}</div>
                    <div class="value red">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                </div>
            </td>
            <td class="spacer-cell"></td>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Saldo Akhir Kas</div>
                    <div class="value blue">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Rekapitulasi Keuangan per Bulan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Bulan</th>
                <th class="text-right" style="width: 17%;">Pemasukan Iuran</th>
                <th class="text-right" style="width: 18%;">Non-Iuran</th>
                <th class="text-right" style="width: 17%;">Total Masuk</th>
                <th class="text-right" style="width: 16%;">Pengeluaran</th>
                <th class="text-right" style="width: 17%;">Selisih</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataBulanan as $b)
            <tr>
                <td>{{ $b['nama_bulan'] }}</td>
                <td class="text-right">Rp {{ number_format($b['pemasukan_iuran'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($b['pemasukan_nonIuran'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($b['total_pemasukan'], 0, ',', '.') }}</td>
                <td class="text-right red">Rp {{ number_format($b['pengeluaran'], 0, ',', '.') }}</td>
                <td class="text-right" style="font-weight:bold;color:{{ $b['saldo'] >= 0 ? '#059669' : '#DC2626' }}">
                    Rp {{ number_format($b['saldo'], 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>TOTAL</td>
                <td class="text-right">Rp {{ number_format(collect($dataBulanan)->sum('pemasukan_iuran'), 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format(collect($dataBulanan)->sum('pemasukan_nonIuran'), 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Digenerate otomatis pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} oleh {{ auth()->user()->nama_lengkap }}
    </div>
</body>
</html>