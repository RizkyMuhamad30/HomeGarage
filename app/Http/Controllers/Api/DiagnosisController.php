<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Diagnosis\DiagnosisService;
use App\Enums\GejalaCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Enum;

class DiagnosisController extends Controller
{
    public function __construct(
        protected DiagnosisService $diagnosisService
    ) {}

    public function diagnose(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vehicle_id' => 'required|exists:vehicles,id',
            'km' => 'required|integer|min:0',
            'gejala' => ['required', new Enum(GejalaCode::class)],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $serviceRecord = $this->diagnosisService->diagnose(
                $request->vehicle_id,
                $request->km,
                $request->gejala
            );

            return response()->json([
                'message' => 'Diagnosis completed',
                'data' => $serviceRecord
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Diagnosis failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
