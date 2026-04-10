<?php

namespace App\Repositories\Contracts;

interface ServiceRecordRepositoryInterface
{
    public function all();
    public function find($id);
    public function getByVehicleId($vehicleId);
    public function create(array $data);
    public function update($id, array $data);
}
