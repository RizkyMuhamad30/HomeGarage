<?php

namespace App\Services\Diagnosis;

use App\DTOs\DiagnosisRequestDTO;
use App\Enums\ServiceStatus;
use App\Repositories\Contracts\ServiceRecordRepositoryInterface;
use App\Repositories\Contracts\VehicleRepositoryInterface;
use App\Services\ML\MlPredictionService;

class DiagnosisService
{
    public function __construct(
        protected VehicleRepositoryInterface $vehicleRepository,
        protected ServiceRecordRepositoryInterface $serviceRecordRepository,
        protected MlPredictionService $mlPredictionService
    ) {}

    public function diagnose(int $vehicleId, int $km, string $gejala)
    {
        // Get vehicle data
        $vehicle = $this->vehicleRepository->find($vehicleId);

        // Build DTO mapping
        $dto = new DiagnosisRequestDTO(
            vehicleId: $vehicle->id,
            km: $km,
            gejala: $gejala,
            merk: $vehicle->merk,
            tipeMotor: $vehicle->tipe_motor,
            kategori: $vehicle->kategori,
            tahun: $vehicle->tahun
        );

        // Record initial state
        $recordData = [
            'vehicle_id' => $vehicleId,
            'km_tempuh' => $km,
            'gejala_code' => $gejala,
            'status' => ServiceStatus::PENDING->value,
        ];
        
        // This transaction starts here if we wanted consistency

        try {
            // Call ML Prediction
            $prediction = $this->mlPredictionService->predict($dto);

            // Update record data with prediction results
            $recordData['predicted_kerusakan'] = $prediction['jenis_kerusakan'] ?? null;
            $recordData['predicted_waktu'] = $prediction['waktu_service'] ?? null;
            $recordData['status'] = ServiceStatus::DIAGNOSED->value;
        } catch (\Exception $e) {
            // If ML fails, status remains pending or could be mapped to an error state. 
            // Fallback could be applied here.
        }

        // Store Service Record
        return $this->serviceRecordRepository->create($recordData);
    }
}
