<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Kirim pesan WhatsApp lewat Fonnte.
     * Otomatis mengubah format nomor 08xx menjadi 628xx (wajib untuk API Fonnte).
     */
    public static function send(?string $phone, string $message): bool
    {
        if (empty($phone) || empty(config('services.fonnte.token'))) {
            return false;
        }

        $normalized = self::normalizePhone($phone);

        $response = Http::withHeaders([
            'Authorization' => config('services.fonnte.token'),
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target'  => $normalized,
            'message' => $message,
        ]);

        if (!$response->successful()) {
            Log::warning('Gagal mengirim WhatsApp via Fonnte', [
                'phone'    => $normalized,
                'response' => $response->body(),
            ]);
            return false;
        }

        return true;
    }

    private static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return $digits;
    }
}