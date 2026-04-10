<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ServiceRecordRepositoryInterface;
use Illuminate\Http\Request;

class ServiceRecordController extends Controller
{
    public function __construct(
        protected ServiceRecordRepositoryInterface $serviceRecordRepository
    ) {}

    public function index()
    {
        $records = $this->serviceRecordRepository->all();
        return response()->json(['data' => $records]);
    }

    public function show($vehicle_id)
    {
        $records = $this->serviceRecordRepository->getByVehicleId($vehicle_id);
        return response()->json(['data' => $records]);
    }
}
