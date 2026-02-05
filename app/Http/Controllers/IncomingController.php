<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomingController extends Controller
{
    /**
     * Display incoming documents for the authenticated user's unit
     */
    public function index()
    {
        $user = Auth::user();
        
        // If admin, show all incoming documents
        if ($user->isAdmin()) {
            $documents = Document::with(['senderUnit', 'receivingUnit'])
                ->where('status', 'incoming')  // Only show incoming status
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            // Regular users: only see incoming documents received by their unit
            $documents = Document::with(['senderUnit', 'receivingUnit'])
                ->where('receiving_unit_id', $user->unit_id)
                ->where('status', 'incoming')  // Only show incoming status
                ->orderBy('created_at', 'desc')
                ->get();
        }
        
        $units = Unit::all();
        
        return view('incoming.incoming', compact('documents', 'units'));
    }
}