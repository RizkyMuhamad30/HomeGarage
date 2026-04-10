<?php

namespace App\Services\ML;

use App\DTOs\DiagnosisRequestDTO;
use Illuminate\Support\Facades\Http;
use Exception;

class MlPredictionService
{
    public function __construct(
        protected MlLoggerService $logger
    ) {}

    public function predict(DiagnosisRequestDTO $dto): array
    {
        $payload = $dto->toArray();
        $startTime = microtime(true);
        $status = 'success';
        $responsePayload = [];

        try {
            $response = Http::timeout(3)
                ->retry(3, 100) // 3 retries, 100ms apart
                ->post(env('ML_API_URL', 'http://localhost:5000/predict'), $payload);

            if ($response->successful()) {
                $responsePayload = $response->json();
                return $responsePayload;
            } else {
                $status = 'error';
                $responsePayload = ['error' => $response->body()];
                throw new Exception('ML API Error: ' . $response->body());
            }
        } catch (Exception $e) {
            $status = 'failed';
            $responsePayload = ['error' => $e->getMessage()];
            throw $e;
        } finally {
            $latency = (int) ((microtime(true) - $startTime) * 1000);
            $this->logger->log($payload, $responsePayload, $status, $latency);
        }
    }
}
