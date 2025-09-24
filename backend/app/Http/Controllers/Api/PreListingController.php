<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PreListing;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PreListingController extends Controller
{
    /**
     * Step 1 (Pre-listing): Patient submits form online
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'last_name'        => 'required|string|max:255',
            'first_name'       => 'required|string|max:255',
            'middle_name'      => 'nullable|string|max:255',
            'address'          => 'required|string|max:500',
            'contact_number'   => 'required|string|max:20',
            'sex'              => 'required|string|max:10',
            'civil_status'     => 'required|string|max:50',
            'spouse_name'      => 'nullable|string|max:255',
            'date_of_birth'    => 'required|date',
            'age'              => 'required|string|max:10',
            'birthplace'       => 'required|string|max:255',
            'nationality'      => 'required|string|max:100',
            'religion'         => 'nullable|string|max:100',
            'occupation'       => 'nullable|string|max:255',
            'employer'         => 'nullable|string|max:255',
            'employer_address' => 'nullable|string|max:255',
            'employer_contact' => 'nullable|string|max:50',
            'father_name'      => 'nullable|string|max:255',
            'father_address'   => 'nullable|string|max:255',
            'father_occupation'=> 'nullable|string|max:255',
            'mother_maiden_name'=> 'nullable|string|max:255',
            'mother_address'   => 'nullable|string|max:255',
            'mother_occupation'=> 'nullable|string|max:255',
            'reason'           => 'required|string|max:500',
            'health_insurance' => 'nullable|in:PhilHealth,Non-PhilHealth',
        ]);

        $preListing = PreListing::create(array_merge($data, [
            'status' => 'pending',
            'type'   => 'pre-listing',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Pre-listing submitted successfully. Please proceed to the front desk for confirmation.',
            'pre_listing' => $preListing,
        ], 201);
    }

    /**
     * Step 1 (Walk-in): Staff registers patient (pending first)
     */
    public function storeWalkIn(Request $request)
    {
        $data = $request->validate([
            'last_name'        => 'required|string|max:255',
            'first_name'       => 'required|string|max:255',
            'middle_name'      => 'nullable|string|max:255',
            'address'          => 'required|string|max:500',
            'contact_number'   => 'required|string|max:20',
            'sex'              => 'required|string|max:10',
            'civil_status'     => 'required|string|max:50',
            'date_of_birth'    => 'required|date',
            'age'              => 'required|string|max:10',
            'birthplace'       => 'required|string|max:255',
            'nationality'      => 'required|string|max:100',
            'reason'           => 'required|string|max:500',
        ]);

        $walkIn = PreListing::create(array_merge($data, [
            'status' => 'pending',   // same as pre-listing
            'queue_number' => null,  // assigned later
            'type' => 'walk-in',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Walk-in patient registered. Please proceed to confirmation for queue number.',
            'pre_listing' => $walkIn,
        ], 201);
    }

    /**
     * Load pre-listings by status & type
     */
    public function loadPendingPreListings(Request $request)
    {
        $status = $request->query('status', 'pending'); // default pending
        $type = $request->query('type', null);          // pre-listing | walk-in | null

        $query = PreListing::where('status', $status);

        if ($type) {
            $query->where('type', $type);
        }

        $preListings = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => $status,
            'type' => $type,
            'pre_listings' => $preListings
        ], 200);
    }

    public function loadConfirmedPreListings(Request $request)
    {
        $status = $request->query('status', 'confirmed');
        $type = $request->query('type', null);

        $query = PreListing::where('status', $status);

        if ($type) {
            $query->where('type', $type);
        }

        $preListings = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => $status,
            'type' => $type,
            'pre_listings' => $preListings
        ], 200);
    }

    /**
     * Delete a pre-listed patient who did not show up
     */
    public function destroyPreListing($id)
    {
        try {
            $preListing = PreListing::findOrFail($id);

            if ($preListing->status === 'confirmed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete a confirmed patient. Please mark as served instead.',
                ], 400);
            }

            $preListing->delete();

            return response()->json([
                'success' => true,
                'message' => 'Listed patient deleted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting record.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Confirm a pre-listed patient
     */
    public function confirm($id)
    {
        try {
            $preListing = PreListing::findOrFail($id);

            if ($preListing->status === 'confirmed') {
                return response()->json([
                    'success' => false,
                    'message' => 'This patient is already confirmed.',
                ], 400);
            }

            $today = Carbon::today();
            $countToday = PreListing::whereDate('created_at', $today)
                ->where('status', 'confirmed')
                ->count();
            $seq = $countToday + 1;
            $queueNumber = sprintf('Q-%s-%03d', $today->format('Ymd'), $seq);

            $preListing->update([
                'status' => 'confirmed',
                'queue_number' => $queueNumber,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pre-listing confirmed and queue number assigned.',
                'queue_number' => $queueNumber,
                'pre_listing' => $preListing,
                'print_url' => route('prelistings.print', ['id' => $preListing->id]),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error during confirmation',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Step 3: Printable ticket (HTML view)
     */
    public function print($id)
    {
        $preListing = PreListing::findOrFail($id);

        if ($preListing->status !== 'confirmed') {
            abort(403, 'Pre-listing not confirmed yet.');
        }

        return view('prelistings.print', compact('preListing'));
    }

    /**
     * Step 4: Printable ticket as PDF
     */
    public function printPdf($id)
    {
        $preListing = PreListing::findOrFail($id);

        if ($preListing->status !== 'confirmed') {
            abort(403, 'Pre-listing not confirmed yet.');
        }

        $pdf = Pdf::loadView('prelistings.print', compact('preListing'))
            ->setPaper('A7', 'portrait');

        return $pdf->stream("ticket_{$preListing->queue_number}.pdf");
    }
}
