<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ServiceRecord;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalVehicles' => Vehicle::count(),
            'totalRecords' => ServiceRecord::count(),
            'diagnosedToday' => ServiceRecord::whereDate('created_at', today())
                ->whereIn('status', ['diagnosed', 'repairing', 'done'])
                ->count(),
            'completedServices' => ServiceRecord::where('status', 'done')->count(),
            'recentRecords' => ServiceRecord::with('vehicle')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
        ]);
    }
}
