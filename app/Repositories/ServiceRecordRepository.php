<?php

namespace App\Repositories;

use App\Models\ServiceRecord;
use App\Repositories\Contracts\ServiceRecordRepositoryInterface;

class ServiceRecordRepository implements ServiceRecordRepositoryInterface
{
    public function all()
    {
        return ServiceRecord::with('vehicle')->orderBy('created_at', 'desc')->get();
    }

    public function find($id)
    {
        return ServiceRecord::with('vehicle')->findOrFail($id);
    }

    public function getByVehicleId($vehicleId)
    {
        return ServiceRecord::where('vehicle_id', $vehicleId)->orderBy('created_at', 'desc')->get();
    }

    public function create(array $data)
    {
        return ServiceRecord::create($data);
    }

    public function update($id, array $data)
    {
        $record = ServiceRecord::findOrFail($id);
        $record->update($data);
        return $record;
    }
}
