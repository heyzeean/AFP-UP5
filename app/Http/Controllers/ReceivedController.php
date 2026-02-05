<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit; // <-- Add this
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReceivedController extends Controller
{
    /**
     * Display received documents (documents that have been received by user's unit)
     * These are documents where:
     * - Your unit is the RECEIVING unit (not sender)
     * - Status is 'received' (you marked them as received from incoming)
     */
    public function index()
    {
        $user = Auth::user();

        // Get all units for dropdowns or displaying names in view
        $units = Unit::all();

        if ($user->isAdmin()) {
            // Admin sees all received documents
            $documents = Document::with(['senderUnit', 'receivingUnit'])
                ->where('status', 'received')
                ->orderBy('updated_at', 'desc')
                ->get();
        } else {
            // Users see ONLY documents that were SENT TO their unit and marked as received
            $documents = Document::with(['senderUnit', 'receivingUnit'])
                ->where('receiving_unit_id', $user->unit_id)
                ->where('status', 'received')
                ->orderBy('updated_at', 'desc')
                ->get();
        }

        // Pass both documents and units to the view
        return view('received.received', compact('documents', 'units'));
    }
}
