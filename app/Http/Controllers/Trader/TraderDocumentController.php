<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\TraderDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TraderDocumentController extends Controller
{
    /**
     * Show documents management page
     */
    public function index()
    {
        $trader = Auth::guard('trader')->user();
        $documents = TraderDocument::where('trader_id', $trader->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $documentTypes = TraderDocument::getDocumentTypes();

        return view('trader.documents.index', compact('documents', 'documentTypes'));
    }

    /**
     * Upload new document
     */
    public function store(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'document_number' => 'nullable|string|max:100',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
        ]);

        try {
            $trader = Auth::guard('trader')->user();

            // Handle file upload
            $file = $request->file('document_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('traders/documents/' . $trader->id, $fileName, 'public');

            // Create document record
            $document = TraderDocument::create([
                'trader_id' => $trader->id,
                'document_type' => $request->document_type,
                'document_number' => $request->document_number,
                'document_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_name' => $fileName,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'verification_status' => TraderDocument::STATUS_PENDING,
                'uploaded_by' => $trader->id,
                'uploaded_from_ip' => $request->ip(),
                'is_active' => true,
            ]);

            return redirect()->route('trader.documents.index')
                ->with('success', 'Document uploaded successfully and pending verification.');

        } catch (\Exception $e) {
            Log::error('Document upload failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to upload document. Please try again.');
        }
    }

    /**
     * Re-upload rejected/expired document
     */
    public function reupload(Request $request, TraderDocument $document)
    {
        // Ensure document belongs to authenticated trader
        if ($document->trader_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to document');
        }

        $request->validate([
            'document_number' => 'nullable|string|max:100',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        try {
            $trader = Auth::guard('trader')->user();

            // Delete old file
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            // Handle new file upload
            $file = $request->file('document_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('traders/documents/' . $trader->id, $fileName, 'public');

            // Update document record
            $document->update([
                'document_number' => $request->document_number ?? $document->document_number,
                'document_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_name' => $fileName,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'verification_status' => TraderDocument::STATUS_PENDING,
                'rejection_reason' => null,
                'admin_remarks' => null,
                'verified_by' => null,
                'verified_at' => null,
                'uploaded_from_ip' => $request->ip(),
            ]);

            return redirect()->route('trader.documents.index')
                ->with('success', 'Document re-uploaded successfully and pending verification.');

        } catch (\Exception $e) {
            Log::error('Document re-upload failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to re-upload document. Please try again.');
        }
    }

    /**
     * Delete document
     */
    public function destroy(TraderDocument $document)
    {
        // Ensure document belongs to authenticated trader
        if ($document->trader_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to document');
        }

        // Only allow deletion of pending or rejected documents
        if ($document->verification_status === TraderDocument::STATUS_VERIFIED) {
            return redirect()->back()
                ->with('error', 'Cannot delete verified documents.');
        }

        try {
            // Delete file from storage
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $document->delete();

            return redirect()->route('trader.documents.index')
                ->with('success', 'Document deleted successfully.');

        } catch (\Exception $e) {
            Log::error('Document deletion failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to delete document. Please try again.');
        }
    }

    /**
     * View document
     */
    public function show(TraderDocument $document)
    {
        // Ensure document belongs to authenticated trader
        if ($document->trader_id !== Auth::guard('trader')->id()) {
            abort(403, 'Unauthorized access to document');
        }

        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'Document file not found');
        }

        return response()->file(Storage::disk('public')->path($document->file_path));
    }
}
