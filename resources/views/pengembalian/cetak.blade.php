@php
    $kondisi = strtolower($rental->kondisi_kendaraan ?? '');
    $kondisiWarna = match(true) {
        str_contains($kondisi, 'baik')  => ['bg' => '#E8F7EC', 'fg' => '#1D7A37'],
        str_contains($kondisi, 'lecet') => ['bg' => '#FEF3E2', 'fg' => '#92400E'],
        str_contains($kondisi, 'ringan') => ['bg' => '#FEF3E2', 'fg' => '#92400E'],
        str_contains($kondisi, 'berat')  => ['bg' => '#FEEBEA', 'fg' => '#B3261E'],
        default => ['bg' => '#F5F5F7', 'fg' => '#6E6E73'],
    };
    $noInvoice = 'INV-RTN-' . str_pad($rental->id, 5, '0', STR_PAD_LEFT);
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pengembalian</title>
    <style>
        @page {
            margin: 0;
        }
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #1D1D1F;
            margin: 0;
        }

        /* ─── Top accent bar (brand strip) ─── */
        .top-bar {
            width: 100%;
            height: 4px;
            background: #0071E3;
        }

        .page-inner {
            margin: 30px 40px 36px;
        }

        .badge {
            display: inline-block;
            background: #0071E3;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1.2px;
            padding: 5px 13px;
            border-radius: 999px;
        }
        h2 {
            color: #1D1D1F;
            margin: 12px 0 2px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: -0.3px;
        }
        .subtitle { color: #6E6E73; margin: 0 0 4px; font-weight: normal; }
        .invoice-no {
            color: #6E6E73;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 11px;
            font-weight: normal;
        }

        .tick-rule {
            border-top: 1px solid #D2D2D7;
            margin: 16px 0 20px;
        }
        .plain-rule {
            border-top: 1px solid #D2D2D7;
            margin: 6px 0 18px;
        }

        .section-label {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #6E6E73;
            margin: 4px 0 10px;
            padding-left: 0;
        }

        table.info-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.info-table td { padding: 6px 0; vertical-align: top; }
        table.info-table td.label { width: 150px; color: #6E6E73; }
        table.info-table td.sep { width: 12px; color: #6E6E73; }
        table.info-table td.value { color: #1D1D1F; font-weight: bold; }
        table.info-table td.value-normal { color: #1D1D1F; font-weight: normal; }

        table.cost-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        table.cost-table td { padding: 7px 0; }
        table.cost-table td.label { width: 180px; color: #6E6E73; }
        table.cost-table td.sep { width: 12px; color: #6E6E73; }
        table.cost-table td.value {
            color: #1D1D1F;
            font-family: 'DejaVu Sans Mono', monospace;
        }
        table.cost-table td.value.is-fine {
            color: #B3261E;
            font-weight: bold;
        }
        table.cost-table tr.divider td { border-top: 1px solid #D2D2D7; padding-top: 12px; }

        .pill {
            display: inline-block;
            font-size: 11px;
            font-weight: bold;
            padding: 3px 12px;
            border-radius: 999px;
            background: {{ $kondisiWarna['bg'] }};
            color: {{ $kondisiWarna['fg'] }};
        }

        .total-box {
            margin-top: 16px;
            padding: 16px 18px;
            background: #F5F5F7;
            border: 1px solid #D2D2D7;
            border-top: 3px solid #0071E3;
            border-radius: 12px;
        }
        .total-label {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #6E6E73;
        }
        .total-value {
            display: block;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 22px;
            font-weight: bold;
            color: #0071E3;
            margin-top: 3px;
        }

        .signature-table { width: 100%; border-collapse: collapse; margin-top: 42px; }
        .signature-table td { width: 50%; vertical-align: top; padding-right: 24px; }
        .signature-line {
            border-top: 1px solid #1D1D1F;
            margin-top: 54px;
            padding-top: 6px;
            font-size: 10.5px;
            color: #6E6E73;
        }
        .signature-role {
            font-size: 11px;
            font-weight: bold;
            color: #1D1D1F;
        }
        .signature-name-hint {
            font-size: 9.5px;
            color: #A1A1A6;
            margin-top: 1px;
        }

        .footer-note {
            margin-top: 26px;
            padding-top: 12px;
            border-top: 1px solid #D2D2D7;
            font-size: 10px;
            color: #A1A1A6;
        }
        .footer-note .company-line {
            color: #6E6E73;
            font-weight: bold;
            margin-bottom: 2px;
        }
    </style>
</head>
<body>

    <div class="top-bar"></div>

    <div class="page-inner">

        <table width="100%">
            <tr>
                <td>
                    <span class="badge">BUKTI PENGEMBALIAN</span>
                    <h2>Bukti Pengembalian Mobil</h2>
                    <p class="subtitle">Rental Mobil Premium</p>
                    <p class="invoice-no">{{ $noInvoice }}</p>
                </td>
                <td align="right" valign="top" style="color:#6E6E73; font-family:'DejaVu Sans Mono', monospace;">
                    {{ now()->format('d M Y H:i') }}
                </td>
            </tr>
        </table>

        <div class="tick-rule"></div>

        <div class="section-label">Detail Penyewaan</div>
        <table class="info-table">
            <tr>
                <td class="label">Nama Penyewa</td>
                <td class="sep">:</td>
                <td class="value">{{ $rental->renter?->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Mobil</td>
                <td class="sep">:</td>
                <td class="value">{{ ($rental->car?->brand ?? '') . ' ' . ($rental->car?->name ?? '-') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Rental</td>
                <td class="sep">:</td>
                <td class="value">{{ optional($rental->start_date)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Harus Kembali</td>
                <td class="sep">:</td>
                <td class="value">{{ optional($rental->end_date)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Kondisi Kendaraan</td>
                <td class="sep">:</td>
                <td class="value">
                    <span class="pill">{{ ucfirst(str_replace('_',' ',$rental->kondisi_kendaraan)) }}</span>
                </td>
            </tr>
            <tr>
                <td class="label">Catatan Admin</td>
                <td class="sep">:</td>
                <td class="value-normal">{{ $rental->catatan_admin ?: '-' }}</td>
            </tr>
        </table>

        <div class="plain-rule"></div>

        <div class="section-label">Rincian Biaya</div>
        <table class="cost-table">
            <tr>
                <td class="label">Harga Rental</td>
                <td class="sep">:</td>
                <td class="value">Rp {{ number_format($rental->harga_rental,0,',','.') }}</td>
            </tr>
            <tr>
                <td class="label">Hari Terlambat</td>
                <td class="sep">:</td>
                <td class="value">{{ $rental->late_days }} hari</td>
            </tr>
            <tr>
                <td class="label">Total Denda</td>
                <td class="sep">:</td>
                <td class="value {{ $rental->total_fine > 0 ? 'is-fine' : '' }}">Rp {{ number_format($rental->total_fine,0,',','.') }}</td>
            </tr>
            <tr class="divider">
                <td class="label">Biaya Kerusakan</td>
                <td class="sep">:</td>
                <td class="value">Rp {{ number_format($rental->damage_fee,0,',','.') }}</td>
            </tr>
        </table>

        <div class="total-box">
            <span class="total-label">Grand Total</span>
            <span class="total-value">Rp {{ number_format($rental->grand_total,0,',','.') }}</span>
        </div>

        <table class="signature-table">
            <tr>
                <td>
                    <div class="signature-line">
                        <span class="signature-role">Admin Rental</span>
                        <div class="signature-name-hint">Nama Terang &amp; Tanda Tangan</div>
                    </div>
                </td>
                <td>
                    <div class="signature-line">
                        <span class="signature-role">Penyewa</span>
                        <div class="signature-name-hint">Nama Terang &amp; Tanda Tangan</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer-note">
            <div class="company-line">Rental Mobil Premium</div>
            Dokumen ini adalah bukti resmi pengembalian kendaraan. Dicetak pada: {{ now()->format('d M Y H:i') }}
        </div>

    </div>

</body>
</html>