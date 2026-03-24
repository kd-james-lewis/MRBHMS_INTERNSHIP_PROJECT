<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\MedicalRecordVital;
use Illuminate\Http\Request;

class MedicalRecordVitalController extends Controller
{
    /**
     * Store or update vital signs for a patient.
     */
    public function store(Request $request, $medicalRecordId)
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $medicalRecord = MedicalRecord::findOrFail($medicalRecordId);

        // Permission check: Only patient themselves or nurse can update vitals
        if ($loggedInUser->id !== $medicalRecord->patient_id && $loggedInUser->role !== 'nurse') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'blood_group' => 'nullable|string|max:10',
            'temperature' => 'nullable|numeric|min:30|max:45',
            'blood_pressure' => 'nullable|string|max:20',
            'heart_rate' => 'nullable|integer|min:30|max:200',
            'respiratory_rate' => 'nullable|integer|min:5|max:50',
            'weight' => 'nullable|numeric|min:10|max:500',
            'height' => 'nullable|numeric|min:50|max:250',
            'oxygen_saturation' => 'nullable|numeric|min:50|max:100',
        ]);

        // Create new vital record (not updating existing)
        $vital = MedicalRecordVital::create([
            'medical_record_id' => $medicalRecordId,
            'blood_group' => $request->blood_group,
            'temperature' => $request->temperature,
            'blood_pressure' => $request->blood_pressure,
            'heart_rate' => $request->heart_rate,
            'respiratory_rate' => $request->respiratory_rate,
            'weight' => $request->weight,
            'height' => $request->height,
            'oxygen_saturation' => $request->oxygen_saturation,
            'recorded_by' => $loggedInUser->id,
        ]);

        return response()->json(['success' => true, 'vital' => $vital], 201);
    }
}
