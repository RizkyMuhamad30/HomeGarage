<?php

namespace App\Services\ML;

use App\Repositories\Contracts\MlLogRepositoryInterface;

class MlLoggerService
{
    public function __construct(
        protected MlLogRepositoryInterface $mlLogRepository
    ) {}

    public function log(array $requestPayload, array $responsePayload, string $status, int $latency): void
    {
        $this->mlLogRepository->create([
            'request_payload' => $requestPayload,
            'response_payload' => $responsePayload,
            'status' => $status,
            'latency' => $latency
        ]);
    }
}
