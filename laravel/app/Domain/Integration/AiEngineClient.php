<?php
namespace App\Domain\Integration;

use Illuminate\Support\Facades\Http;

/** Cliente do serviço Python (contrato versionado /api/v1, idempotente por UUID). */
class AiEngineClient
{
    public function submit(string $endpoint, array $payload): array
    {
        $body = json_encode($payload);
        return Http::baseUrl(config('carvision.ai_engine_url'))
            ->withHeaders(['X-CarVision-Signature' => hash_hmac('sha256', $body, config('carvision.shared_secret'))])
            ->withBody($body, 'application/json')
            ->timeout(30)->retry(3, 500)
            ->post("/api/v1/{$endpoint}")->throw()->json();
    }

    public function cancel(string $jobId): void
    {
        Http::baseUrl(config('carvision.ai_engine_url'))->post("/api/v1/jobs/{$jobId}/cancel")->throw();
    }
}
