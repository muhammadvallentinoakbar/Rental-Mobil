@component('mail::message')
# Pembayaran Anda Telah Diverifikasi

Halo {{ $rental->renter->name }},

Kami dengan senang hati menginformasikan bahwa pembayaran Anda telah berhasil diverifikasi oleh admin.

**Detail Pembayaran:**
- Nomor Invoice: {{ $rental->invoice_number }}
- Mobil: {{ $rental->car->name }}
- Tanggal Sewa: {{ $rental->start_date->format('d F Y') }} sampai {{ $rental->end_date->format('d F Y') }}
- Total Pembayaran: Rp {{ number_format($rental->total_price, 0, ',', '.') }}
- Status Pembayaran: Lunas
- Status Sewa: Diproses

Segera hubungi admin untuk pengambilan mobil sesuai dengan jadwal yang telah disepakati.

Terima kasih telah memilih layanan kami.

Salam hormat,
{{ config('app.name') }}
@endcomponent