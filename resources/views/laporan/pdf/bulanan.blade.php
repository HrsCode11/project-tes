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

        /* Summary Cards (Table layout for DomPDF compatibility) */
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

        /* Data Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #F1F5F9;
            border: 1px solid #CBD5E1;
            padding: 9px 12px;
            text-align: left;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #475569;
        }
        .data-table td {
            border: 1px solid #E2E8F0;
            padding: 9px 12px;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) td {
            background-color: #F8FAFC;
        }
        .data-table tr.total-row td {
            background-color: #F1F5F9;
            border-top: 1.5px solid #CBD5E1;
            font-weight: bold;
            padding: 10px 12px;
        }

        .text-left   { text-align: left !important; }
        .text-center { text-align: center !important; }
        .text-right  { text-align: right !important; }

        .empty-box {
            border: 1px dashed #CBD5E1;
            border-radius: 6px;
            padding: 20px;
            text-align: center;
            color: #64748B;
            background-color: #F8FAFC;
            margin-bottom: 20px;
        }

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
        <h1>LAPORAN KEUANGAN BULANAN</h1>
        <p class="sub">RT 04 · Kelurahan Dukuh · Kecamatan Lembeyan · Kabupaten Magetan</p>
        <p class="periode">Periode: {{ \Carbon\Carbon::create()->month($bulan)->locale('id')->translatedFormat('F') }} {{ $tahun }}</p>
    </div>

    <!-- Summary -->
    <table class="summary-table">
        <tr>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Total Pemasukan</div>
                    <div class="value green">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </td>
            <td class="spacer-cell"></td>
            <td class="card-cell">
                <div class="summary-box">
                    <div class="label">Total Pengeluaran</div>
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

    @if($pembayaran->isEmpty() && $pemasukan->isEmpty() && $pengeluaran->isEmpty())
    <div class="empty-box">
        Belum ada transaksi pemasukan maupun pengeluaran pada periode ini.
    </div>
    @endif

    <!-- Pemasukan dari Iuran -->
    @if($pembayaran->count() > 0)
    @php
        $rekapIuran = $pembayaran->groupBy(fn($p) => $p->tagihan->iuran_id);
    @endphp
    <div class="section-title">Pemasukan dari Iuran</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 40%;">Nama Iuran</th>
                <th class="text-center" style="width: 20%;">Jumlah Pembayar</th>
                <th class="text-right" style="width: 20%;">Nominal / Warga</th>
                <th class="text-right" style="width: 20%;">Total Terkumpul</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapIuran as $grup)
            @php $itemPertama = $grup->first(); @endphp
            <tr>
                <td>{{ $itemPertama->tagihan->iuran->nama_iuran }}</td>
                <td class="text-center">{{ $grup->count() }} warga</td>
                <td class="text-right">Rp {{ number_format($itemPertama->nominal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($grup->sum('nominal'), 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" class="text-right">Total ({{ $pembayaran->count() }} transaksi)</td>
                <td class="text-right green">
                    Rp {{ number_format($totalPemasukanIuran, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Pemasukan Non-Iuran -->
    @if($pemasukan->count() > 0)
    <div class="section-title">Pemasukan Non-Iuran</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 33%;">Keterangan</th>
                <th style="width: 16%;">Kategori</th>
                <th style="width: 16%;">Sumber</th>
                <th class="text-right" style="width: 20%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemasukan as $p)
            <tr>
                <td>{{ $p->tgl_masuk->format('d/m/Y') }}</td>
                <td>{{ $p->keterangan }}</td>
                <td>{{ ucfirst($p->kategori) }}</td>
                <td>{{ $p->sumber ?? '—' }}</td>
                <td class="text-right">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">Total</td>
                <td class="text-right green">
                    Rp {{ number_format($totalPemasukanNonIuran, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Pengeluaran -->
    @if($pengeluaran->count() > 0)
    <div class="section-title">Pengeluaran</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 33%;">Keterangan</th>
                <th style="width: 16%;">Kategori</th>
                <th style="width: 16%;">Penerima</th>
                <th class="text-right" style="width: 20%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengeluaran as $p)
            <tr>
                <td>{{ $p->tgl_keluar->format('d/m/Y') }}</td>
                <td>{{ $p->keterangan }}</td>
                <td>{{ ucfirst($p->kategori) }}</td>
                <td>{{ $p->penerima ?? '—' }}</td>
                <td class="text-right">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">Total</td>
                <td class="text-right red">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>
    @endif

    <div class="footer">
        Digenerate otomatis pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} oleh {{ auth()->user()->nama_lengkap }}
    </div>
</body>
</html>