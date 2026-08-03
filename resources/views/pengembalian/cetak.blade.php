@php
    $kondisi = strtolower($rental->kondisi_kendaraan ?? '');
    $kondisiWarna = match(true) {
        str_contains($kondisi, 'baik')  => ['bg' => '#E3F2F0', 'fg' => '#0B5C56'],
        str_contains($kondisi, 'lecet') => ['bg' => '#FEF3E2', 'fg' => '#92400E'],
        str_contains($kondisi, 'ringan') => ['bg' => '#FEF3E2', 'fg' => '#92400E'],
        str_contains($kondisi, 'berat')  => ['bg' => '#FDECEC', 'fg' => '#B91C1C'],
        default => ['bg' => '#F1F5F9', 'fg' => '#475569'],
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
            color: #0F172A;
            margin: 0;
        }

        /* ─── Top accent bar (brand strip) ─── */
        .top-bar {
            width: 100%;
            height: 8px;
            background: #0F766E;
        }

        .page-inner {
            margin: 30px 40px 36px;
        }

        .badge {
            display: inline-block;
            background: #0F766E;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1.2px;
            padding: 5px 13px;
            border-radius: 4px;
        }
        h2 {
            color: #0F172A;
            margin: 12px 0 2px;
            font-size: 20px;
        }
        .subtitle { color: #64748B; margin: 0 0 4px; font-weight: bold; }
        .invoice-no {
            color: #0F766E;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 11px;
            font-weight: bold;
        }

        .tick-rule {
            border-top: 2px dashed #CBD5E1;
            margin: 16px 0 20px;
        }
        .plain-rule {
            border-top: 1px solid #E2E8F0;
            margin: 6px 0 18px;
        }

        .section-label {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #64748B;
            margin: 4px 0 10px;
            border-left: 3px solid #0F766E;
            padding-left: 8px;
        }

        table.info-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.info-table td { padding: 6px 0; vertical-align: top; }
        table.info-table td.label { width: 150px; color: #64748B; }
        table.info-table td.sep { width: 12px; color: #64748B; }
        table.info-table td.value { color: #0F172A; font-weight: bold; }
        table.info-table td.value-normal { color: #0F172A; font-weight: normal; }

        table.cost-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        table.cost-table td { padding: 7px 0; }
        table.cost-table td.label { width: 180px; color: #64748B; }
        table.cost-table td.sep { width: 12px; color: #64748B; }
        table.cost-table td.value {
            color: #0F172A;
            font-family: 'DejaVu Sans Mono', monospace;
        }
        table.cost-table td.value.is-fine {
            color: #B91C1C;
            font-weight: bold;
        }
        table.cost-table tr.divider td { border-top: 1px solid #E2E8F0; padding-top: 12px; }

        .pill {
            display: inline-block;
            font-size: 11px;
            font-weight: bold;
            padding: 3px 11px;
            border-radius: 3px;
            background: {{ $kondisiWarna['bg'] }};
            color: {{ $kondisiWarna['fg'] }};
        }

        .total-box {
            margin-top: 16px;
            padding: 16px 18px;
            background: #E3F2F0;
            border: 1px solid #0F766E;
            border-left: 5px solid #0F766E;
            border-radius: 6px;
        }
        .total-label {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #0B5C56;
        }
        .total-value {
            display: block;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 22px;
            font-weight: bold;
            color: #0F172A;
            margin-top: 3px;
        }

        .signature-table { width: 100%; border-collapse: collapse; margin-top: 42px; }
        .signature-table td { width: 50%; vertical-align: top; padding-right: 24px; }
        .signature-line {
            border-top: 1px solid #0F172A;
            margin-top: 54px;
            padding-top: 6px;
            font-size: 10.5px;
            color: #64748B;
        }
        .signature-role {
            font-size: 11px;
            font-weight: bold;
            color: #0F172A;
        }
        .signature-name-hint {
            font-size: 9.5px;
            color: #94A3B8;
            margin-top: 1px;
        }

        .footer-note {
            margin-top: 26px;
            padding-top: 12px;
            border-top: 1px solid #E2E8F0;
            font-size: 10px;
            color: #94A3B8;
        }
        .footer-note .company-line {
            color: #64748B;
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
                <td align="right" valign="top" style="color:#64748B; font-family:'DejaVu Sans Mono', monospace;">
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