<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LabTestController extends Controller
{
    /**
     * Store a lab test request.
     */
    public function storeRequest(Request $request, $medicalRecordId)
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Only doctors can create lab test requests
        if ($loggedInUser['role'] !== 'doctor') {
            return response()->json(['error' => 'Only doctors can request lab tests'], 403);
        }

        $medicalRecord = MedicalRecord::findOrFail($medicalRecordId);

        // Validate request
        $request->validate([
            'description' => 'required|string|min:10|max:1000',
        ]);

        // Create lab test request
        $labTest = LabTest::create([
            'medical_record_id' => $medicalRecordId,
            'patient_id' => $medicalRecord->patient_id,
            'doctor_id' => $loggedInUser['id'],
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return response()->json(['success' => true, 'labTest' => $labTest], 201);
    }

    /**
     * Upload lab test result.
     */
    public function uploadResult(Request $request, $labTestId)
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Only lab technicians can upload results
        if ($loggedInUser['role'] !== 'lab_technician') {
            return response()->json(['error' => 'Only lab technicians can upload results'], 403);
        }

        $labTest = LabTest::findOrFail($labTestId);

        // Validate file upload
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,gif|max:10240', // 10MB max
        ]);

        // Store file
        $file = $request->file('file');
        $patient = User::find($labTest->patient_id);
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs("lab_results/patient_{$labTest->patient_id}", $fileName, 'public');

        // Update lab test with file and status
        $labTest->update([
            'file_path' => $filePath,
            'file_extension' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getClientMimeType(),
            'status' => 'completed',
        ]);

        return response()->json(['success' => true, 'labTest' => $labTest], 200);
    }

    /**
     * Download lab test result.
     */
    public function download($labTestId)
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return redirect('/login')->with('error', 'Please login first');
        }

        $labTest = LabTest::findOrFail($labTestId);

        // Check permission: Allow if logged-in user is the patient or doctor
        if ($loggedInUser['id'] !== $labTest->patient_id && $loggedInUser['id'] !== $labTest->doctor_id) {
            if ($loggedInUser['role'] === 'patient') {
                return redirect()->back()->with('error', 'You do not have permission to download this document');
            }
        }

        // Check if file exists
        if (!$labTest->file_path || !Storage::disk('public')->exists($labTest->file_path)) {
            return redirect()->back()->with('error', 'Result file is not available for download');
        }

        // Download file
        return Storage::disk('public')->download($labTest->file_path, 'lab_result_' . $labTest->id . '.' . $labTest->file_extension);
    }

    /**
     * Get lab tests for a medical record.
     */
    public function getLabTests($medicalRecordId)
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $medicalRecord = MedicalRecord::findOrFail($medicalRecordId);

        // Check permission
        if ($loggedInUser['id'] !== $medicalRecord->patient_id && $loggedInUser['role'] === 'patient') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $labTests = $medicalRecord->labTests()->latest()->get();

        return response()->json(['labTests' => $labTests], 200);
    }

    /**
     * Get pending lab tests for a patient (for lab technician dashboard).
     */
    public function getPendingLabTests($patientId)
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Only lab technicians can view this
        if ($loggedInUser['role'] !== 'lab_technician') {
            return response()->json(['error' => 'Only lab technicians can view pending tests'], 403);
        }

        $medicalRecord = MedicalRecord::where('patient_id', $patientId)->first();
        if (!$medicalRecord) {
            return response()->json(['labTests' => []], 200);
        }

        $labTests = $medicalRecord->labTests()
            ->where('status', 'pending')
            ->latest()
            ->get();

        return response()->json(['labTests' => $labTests], 200);
    }
}
