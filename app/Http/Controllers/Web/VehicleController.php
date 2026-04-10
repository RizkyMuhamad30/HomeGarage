<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\VehicleRepositoryInterface;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function __construct(
        protected VehicleRepositoryInterface $vehicleRepository
    ) {}

    public function index()
    {
        $vehicles = Vehicle::orderBy('created_at', 'desc')->paginate(15);
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merk' => 'required|string|max:255',
            'tipe_motor' => 'required|string|max:255',
            'kategori' => 'required|in:sport,bebek,matic',
            'tahun' => 'required|integer|min:1950|max:' . date('Y'),
        ]);

        $this->vehicleRepository->create($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle added successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        return view('vehicles.show', compact('vehicle'));
    }
}
