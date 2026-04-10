<?php

namespace App\Repositories;

use App\Models\Vehicle;
use App\Repositories\Contracts\VehicleRepositoryInterface;

class VehicleRepository implements VehicleRepositoryInterface
{
    public function all()
    {
        return Vehicle::all();
    }

    public function find($id)
    {
        return Vehicle::findOrFail($id);
    }

    public function create(array $data)
    {
        return Vehicle::create($data);
    }

    public function update($id, array $data)
    {
        $record = Vehicle::findOrFail($id);
        $record->update($data);
        return $record;
    }

    public function delete($id)
    {
        return Vehicle::destroy($id);
    }
}
