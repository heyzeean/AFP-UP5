<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Get the next document number for auto-increment
     */
    public function getNextDocumentNumber()
    {
        $user = Auth::user();
        $year = now()->year;
        
        // Get the last document number for this unit in current year
        $lastDocument = Document::where('sender_unit_id', $user->unit_id)
            ->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastDocument) {
            // Extract the number from the last document number
            // Format: UNIT-YEAR-XXX (e.g., UNIT-2024-001)
            preg_match('/\d+$/', $lastDocument->document_number, $matches);
            $lastNumber = isset($matches[0]) ? (int)$matches[0] : 0;
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        // Format: UNIT-YEAR-XXX
        $unitCode = strtoupper(substr($user->unit->name, 0, 4)); // First 4 letters of unit name
        $documentNumber = sprintf('%s-%s-%03d', $unitCode, $year, $nextNumber);
        
        return response()->json(['document_number' => $documentNumber]);
    }

    /**
     * Store a new document
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'document_number' => 'required|unique:documents,document_number',
            'title' => 'required|string|max:255',
            'receiving_unit_id' => 'required|exists:units,id',
            'document_type' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
        ]);
        
        // Prevent sending to same unit
        if ($request->receiving_unit_id == $user->unit_id) {
            return back()->withErrors(['receiving_unit_id' => 'You cannot send a document to your own unit.']);
        }
        
        // Handle file upload
        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('documents', $fileName, 'public');
        }
        
        // Create document
        Document::create([
            'document_number' => $request->document_number,
            'title' => $request->title,
            'document_type' => $request->document_type,
            'sender_unit_id' => $user->unit_id, // Current user's unit
            'receiving_unit_id' => $request->receiving_unit_id,
            'file_path' => $filePath,
            'status' => 'incoming', // Default status
        ]);
        
        return redirect()->route('incoming.index')
            ->with('success', 'Document sent successfully!');
    }

    /**
     * Mark document as received
     */
    public function receive($id)
    {
        $user = Auth::user();
        $document = Document::findOrFail($id);
        
        // Check if user's unit is the receiving unit
        if ($document->receiving_unit_id !== $user->unit_id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Check if document is in incoming status
        if ($document->status !== 'incoming') {
            return back()->with('error', 'Document cannot be received. Current status: ' . $document->status);
        }
        
        $document->update([
            'status' => 'received',
            'received_at' => now(),
            'received_by' => $user->id,
        ]);
        
        return back()->with('success', 'Document marked as received!');
    }

    /**
     * Mark document as rejected
     */
    public function reject($id)
    {
        $user = Auth::user();
        $document = Document::findOrFail($id);
        
        // Check if user's unit is the receiving unit
        if ($document->receiving_unit_id !== $user->unit_id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Check if document is in incoming status
        if ($document->status !== 'incoming') {
            return back()->with('error', 'Document cannot be rejected. Current status: ' . $document->status);
        }
        
        $document->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => $user->id,
        ]);
        
        return back()->with('success', 'Document rejected successfully!');
    }

    /**
     * View document details
     */
    public function view($id)
    {
        $user = Auth::user();
        $document = Document::with(['senderUnit', 'receivingUnit'])->findOrFail($id);
        
        // Check access: admin OR sender unit OR receiving unit
        if (!$user->isAdmin() && 
            $document->sender_unit_id !== $user->unit_id && 
            $document->receiving_unit_id !== $user->unit_id) {
            abort(403, 'You do not have access to view this document.');
        }
        
        return view('incoming.view', compact('document'));
    }

    /**
     * Download document file
     */
    public function download($id)
    {
        $user = Auth::user();
        $document = Document::findOrFail($id);
        
        // Check access: admin OR sender unit OR receiving unit
        if (!$user->isAdmin() && 
            $document->sender_unit_id !== $user->unit_id && 
            $document->receiving_unit_id !== $user->unit_id) {
            abort(403, 'You do not have access to download this document.');
        }
        
        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'File not found.');
        }
        
        return Storage::disk('public')->download($document->file_path);
    }
}