<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;padding:0;background:#F8FAFC;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#FFFFFF;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(15,23,42,0.08);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#0F172A,#1E293B);padding:28px 32px;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#5EEAD4;margin-bottom:8px;">
                                DriveX &mdash; Notifikasi Sewa
                            </div>
                            <div style="font-size:19px;font-weight:800;color:#ffffff;">
                                {{ $title }}
                            </div>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:32px;">
                            <p style="font-size:15px;color:#0F172A;line-height:1.7;margin:0 0 20px;">
                                Halo, <strong>{{ $rental->renter->name }}</strong>!
                            </p>
                            <p style="font-size:14.5px;color:#334155;line-height:1.8;margin:0 0 24px;">
                                {{ $body }}
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background:#F8FAFC;border:1px solid #E5E7EB;border-radius:12px;padding:16px 20px;margin-bottom:8px;">
                                <tr>
                                    <td style="font-size:13px;color:#64748B;padding:4px 0;">Mobil</td>
                                    <td style="font-size:13px;color:#0F172A;font-weight:700;text-align:right;padding:4px 0;">
                                        {{ $rental->car->brand }} {{ $rental->car->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px;color:#64748B;padding:4px 0;">Periode Sewa</td>
                                    <td style="font-size:13px;color:#0F172A;font-weight:700;text-align:right;padding:4px 0;">
                                        {{ \Carbon\Carbon::parse($rental->start_date)->format('d M Y') }}
                                        &mdash;
                                        {{ \Carbon\Carbon::parse($rental->end_date)->format('d M Y') }}
                                    </td>
                                </tr>
                                @if($rental->invoice_number)
                                <tr>
                                    <td style="font-size:13px;color:#64748B;padding:4px 0;">No. Invoice</td>
                                    <td style="font-size:13px;color:#0F172A;font-weight:700;text-align:right;padding:4px 0;">
                                        {{ $rental->invoice_number }}
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:20px 32px;border-top:1px solid #E5E7EB;">
                            <p style="font-size:12px;color:#94A3B8;margin:0;line-height:1.6;">
                                Email ini dikirim otomatis oleh sistem DriveX. Jika ada pertanyaan, silakan hubungi customer service kami.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>