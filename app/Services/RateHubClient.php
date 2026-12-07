<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RateHubClient
{
    /**
     * Send an authenticated rating payload from WebPKL to the RateHub v1 API.
     *
     * @throws RuntimeException When RateHub base URL or API secret is missing.
     */
    public function submitRating(
        ?string $userName,
        ?string $userClass,
        int $appearanceRating,
        int $performanceRating,
        ?string $comment = null
    ): Response {
        $baseUrl = rtrim((string) config('services.ratehub.base_url', ''), '/');
        $source = trim((string) config('services.ratehub.source', 'webpkl')) ?: 'webpkl';
        $secret = trim((string) config('services.ratehub.api_secret', ''));

        if ($baseUrl === '' || $secret === '') {
            throw new RuntimeException('Konfigurasi integrasi RateHub belum lengkap.');
        }

        $payload = [
            'source' => $source,
            'name' => $userName,
            'class' => $userClass,
            'website_appearance_rating' => $appearanceRating,
            'website_performance_rating' => $performanceRating,
            'comment' => $comment,
        ];

        $rawBody = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $timestamp = (string) time();
        $nonce = bin2hex(random_bytes(16));
        $canonicalPayload = "{$timestamp}.{$nonce}.{$rawBody}";
        $signature = hash_hmac('sha256', $canonicalPayload, $secret);

        return Http::timeout(10)
            ->acceptJson()
            ->withHeaders([
                'X-RateHub-Source' => $source,
                'X-RateHub-Timestamp' => $timestamp,
                'X-RateHub-Nonce' => $nonce,
                'X-RateHub-Signature' => $signature,
            ])
            ->withBody($rawBody, 'application/json')
            ->post("{$baseUrl}/api/v1/ratings");
    }
}
