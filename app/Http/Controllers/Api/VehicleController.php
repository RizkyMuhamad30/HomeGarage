<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\VehicleRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VehicleController extends Controller
{
    public function __construct(
        protected VehicleRepositoryInterface $vehicleRepository
    ) {}

    public function index()
    {
        $vehicles = $this->vehicleRepository->all();
        return response()->json(['data' => $vehicles]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'merk' => 'required|string|max:255',
            'tipe_motor' => 'required|string|max:255',
            'kategori' => 'required|in:sport,bebek,matic',
            'tahun' => 'required|integer|min:1950|max:' . date('Y'),
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vehicle = $this->vehicleRepository->create($validator->validated());

        return response()->json([
            'message' => 'Vehicle created successfully',
            'data' => $vehicle
        ], 201);
    }

    public function show($id)
    {
        try {
            $vehicle = $this->vehicleRepository->find($id);
            return response()->json(['data' => $vehicle]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Vehicle not found'], 404);
        }
    }
}
