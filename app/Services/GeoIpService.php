<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeoIpService
{
    public function getUserInformation(?string $ip): array
    {
        $default = [
            'ip' => $ip,
            'city' => null,
            'country' => null,
        ];

        if (!$ip || !filter_var($ip, FILTER_VALIDATE_IP)) {
            return $default;
        }

        try {
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(5)
                ->get('https://ipwho.is/' . $ip);

            if (!$response->successful()) {
                return $default;
            }

            $data = $response->json();

            if (!is_array($data) || !($data['success'] ?? false)) {
                return $default;
            }

            return [
                'ip' => $ip,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
            ];

        } catch (\Throwable $e) {
            Log::warning('GeoIP lookup failed', [
                'ip' => $ip,
                'error' => $e->getMessage(),
            ]);

            return $default;
        }
    }
}
