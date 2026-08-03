@component('mail::message')
# Penyewaan Mobil Telah Selesai

Halo {{ $rental->renter->name }},

Kami ingin menginformasikan bahwa penyewaan mobil Anda telah selesai.

**Detail Penyelesaian:**
- Nomor Invoice: {{ $rental->invoice_number }}
- Mobil: {{ $rental->car->name }}
- Tanggal Sewa: {{ $rental->start_date->format('d F Y') }} sampai {{ $rental->end_date->format('d F Y') }}
- Tanggal Pengembalian: {{ $rental->returned_at->format('d F Y H:i') }}
- Total Denda Keterlambatan: Rp {{ number_format($rental->total_fine, 0, ',', '.') }}
- Biaya Kerusakan: Rp {{ number_format($rental->damage_fee, 0, ',', '.') }}
- Grand Total: Rp {{ number_format($rental->grand_total, 0, ',', '.') }}
- Status Sewa: Selesai

Terima kasih telah menggunakan layanan kami. Kami harap Anda puas dengan mobil yang disewa dan kembali lagi untuk penyewaan berikutnya.

Salam hormat,
{{ config('app.name') }}
@endcomponent