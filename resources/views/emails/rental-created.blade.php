@component('mail::message')
# Konfirmasi Penyewaan Mobil

Halo {{ $rental->renter->name }},

Terima kasih telah menyewa mobil kami. Berikut adalah detail penyewaan Anda:

**Detail Penyewaan:**
- Nomor Invoice: {{ $rental->invoice_number }}
- Mobil: {{ $rental->car->name }}
- Tanggal Sewa: {{ $rental->start_date->format('d F Y') }} sampai {{ $rental->end_date->format('d F Y') }}
- Durasi: {{ $rental->duration_days }} hari
- Harga per Hari: Rp {{ number_format($rental->price_per_day, 0, ',', '.') }}
- Total Harga: Rp {{ number_format($rental->total_price, 0, ',', '.') }}
- Status Pembayaran: {{ ucfirst($rental->payment_status) }}

Silakan lakukan pembayaran sesuai dengan total harga yang tercantum di atas.

Terima kasih telah memilih layanan kami.

Salam hormat,
{{ config('app.name') }}
@endcomponent