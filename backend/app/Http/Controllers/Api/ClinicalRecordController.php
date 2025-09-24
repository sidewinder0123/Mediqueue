<?php

namespace App\Http\Controllers\Api;

use App\Models\ClinicalRecord;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClinicalRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ClinicalRecord::query();

        // 🔍 Add search by patient_name if query parameter is present
        if ($request->has('patient_name')) {
            $query->where('patient_name', 'like', '%' . $request->patient_name . '%');
        }

        $records = $query->orderBy('created_at', 'desc')->get();

        return response()->json($records, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeRecord(Request $request)
    {
        $data = $request->validate([
            'patient_name'    => 'required|string|max:255',
            'note_type'       => 'nullable|string|max:255',
            'author'          => 'nullable|string|max:255',
            'last_updated_by' => 'nullable|string|max:255',
            'last_updated'    => 'nullable|date',
            'pdf_file'        => 'nullable|file|mimes:pdf|max:2048', // only pdf
        ]);

        // handle PDF upload
        if ($request->hasFile('pdf_file')) {
            $data['pdf_file'] = $request->file('pdf_file')->store('clinical_pdfs', 'public');
        }

        $record = ClinicalRecord::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Clinical record created successfully',
            'data'    => $record
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function loadRecord($id)
    {
        $record = ClinicalRecord::find($id);

        if (!$record) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        return response()->json($record, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateRecord(Request $request, $id)
    {
        $record = ClinicalRecord::find($id);

        if (!$record) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        $data = $request->validate([
            'patient_name'    => 'sometimes|string|max:255',
            'note_type'       => 'nullable|string|max:255',
            'author'          => 'nullable|string|max:255',
            'last_updated_by' => 'nullable|string|max:255',
            'last_updated'    => 'nullable|date',
            'pdf_file'        => 'nullable|file|mimes:pdf|max:2048',
        ]);

        // handle new PDF upload
        if ($request->hasFile('pdf_file')) {
            // delete old file if exists
            if ($record->pdf_file) {
                Storage::disk('public')->delete($record->pdf_file);
            }
            $data['pdf_file'] = $request->file('pdf_file')->store('clinical_pdfs', 'public');
        }

        $record->updateRecord($data);

        return response()->json([
            'success' => true,
            'message' => 'Clinical record updated successfully',
            'data'    => $record
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyRecord($id)
    {
        $record = ClinicalRecord::find($id);

        if (!$record) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        // delete pdf if exists
        if ($record->pdf_file) {
            Storage::disk('public')->delete($record->pdf_file);
        }

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Clinical record deleted successfully'
        ], 200);
    }
}
