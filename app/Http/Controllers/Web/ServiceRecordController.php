<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ServiceRecord;
use Illuminate\Http\Request;

class ServiceRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceRecord::with('vehicle')->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = $query->paginate(15);

        return view('service_records.index', compact('records'));
    }

    public function show(ServiceRecord $serviceRecord)
    {
        $serviceRecord->load('vehicle');
        return view('service_records.show', ['record' => $serviceRecord]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diagnosed,repairing,done',
        ]);

        $record = ServiceRecord::findOrFail($id);
        $record->update(['status' => $request->status]);

        $statusLabel = ucfirst($request->status);
        return back()->with('success', "Status updated to {$statusLabel}.");
    }

    public function submitValidation(Request $request, $id)
    {
        $validated = $request->validate([
            'actual_kerusakan' => 'required|string|max:255',
            'actual_waktu' => 'required|integer|min:1',
            'validated_by_mechanic' => 'required|accepted',
        ]);

        $record = ServiceRecord::findOrFail($id);
        $record->update([
            'actual_kerusakan' => $validated['actual_kerusakan'],
            'actual_waktu' => $validated['actual_waktu'],
            'validated_by_mechanic' => true,
        ]);

        return back()->with('success', 'Validation submitted successfully.');
    }
}
