<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Diagnosis\DiagnosisService;
use App\Enums\GejalaCode;
use App\Models\Vehicle;
use App\Models\ServiceRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class DiagnosisController extends Controller
{
    public function __construct(
        protected DiagnosisService $diagnosisService
    ) {}

    public function create()
    {
        $vehicles = Vehicle::orderBy('merk')->get()->mapWithKeys(function ($v) {
            return [$v->id => "{$v->merk} {$v->tipe_motor} ({$v->tahun})"];
        })->toArray();

        return view('diagnosis.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'km' => 'required|integer|min:0',
            'gejala' => ['required', new Enum(GejalaCode::class)],
        ]);

        try {
            $record = $this->diagnosisService->diagnose(
                $validated['vehicle_id'],
                $validated['km'],
                $validated['gejala']
            );

            return redirect()->route('diagnosis.result', $record->id)
                ->with('success', 'Diagnosis completed successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Diagnosis failed: ' . $e->getMessage());
        }
    }

    public function result($id)
    {
        $record = ServiceRecord::with('vehicle')->findOrFail($id);
        return view('diagnosis.result', compact('record'));
    }
}
