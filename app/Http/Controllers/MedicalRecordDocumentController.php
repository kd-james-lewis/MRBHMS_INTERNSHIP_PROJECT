<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\MedicalRecordDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedicalRecordDocumentController extends Controller
{
    /**
     * Store a document for a medical record.
     */
    public function store(Request $request, $medicalRecordId)
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $medicalRecord = MedicalRecord::findOrFail($medicalRecordId);

        // Check permission based on document type
        $documentType = $request->document_type;
        
        if ($documentType === 'diagnosis' || $documentType === 'consultation' || $documentType === 'prescription') {
            if ($loggedInUser->role !== 'doctor') {
                return response()->json(['error' => 'Only doctors can create this document'], 403);
            }
        } elseif ($documentType === 'lab_result') {
            if ($loggedInUser->role !== 'lab_technician') {
                return response()->json(['error' => 'Only lab technicians can upload lab results'], 403);
            }
        }

        $request->validate([
            'document_type' => 'required|in:diagnosis,consultation,lab_result,prescription',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file' => 'required|file|max:10240', // 10MB max
        ]);

        // Store file
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs("medical_records/patient_{$medicalRecord->patient_id}/{$documentType}", $fileName, 'public');

        // Create document record
        $document = MedicalRecordDocument::create([
            'medical_record_id' => $medicalRecordId,
            'document_type' => $documentType,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_extension' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getClientMimeType(),
            'created_by' => $loggedInUser->id,
        ]);

        return response()->json(['success' => true, 'document' => $document], 201);
    }

    /**
     * Download a document.
     */
    public function download($documentId)
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return redirect('/login')->with('error', 'Please login first');
        }

        $document = MedicalRecordDocument::findOrFail($documentId);
        $medicalRecord = $document->medicalRecord;

        // Check permission: Allow if logged-in user is the patient, or if logged-in user is staff
        if ($loggedInUser->id !== $medicalRecord->patient_id && $loggedInUser->role === 'patient') {
            return redirect()->back()->with('error', 'You do not have permission to download this document');
        }

        return Storage::disk('public')->download($document->file_path, $document->title . '.' . $document->file_extension);
    }
}
