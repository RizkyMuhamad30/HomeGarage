<?php

namespace App\Repositories;

use App\Models\MlLog;
use App\Repositories\Contracts\MlLogRepositoryInterface;

class MlLogRepository implements MlLogRepositoryInterface
{
    public function create(array $data)
    {
        return MlLog::create($data);
    }
}
