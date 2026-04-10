<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    /**
     * Display the medical record for a patient.
     */
    public function show($patientId)
    {
        // Get logged-in user
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return redirect('/login')->with('error', 'Please login first');
        }

        // Get the patient
        $patient = User::findOrFail($patientId);

        // Check permission: Allow if logged-in user is the patient, or if logged-in user is staff
        if ($loggedInUser->id !== $patientId && $loggedInUser->role === 'patient') {
            return redirect()->back()->with('error', 'You do not have permission to view this record');
        }

        // Get or create medical record
        $medicalRecord = MedicalRecord::where('patient_id', $patientId)->first();
        if (!$medicalRecord) {
            $medicalRecord = MedicalRecord::create(['patient_id' => $patientId]);
        }

        // Get all data for the record
        $latestVital = $medicalRecord->latestVital()->first();
        $diagnoses = $medicalRecord->diagnoses()->get();
        $consultations = $medicalRecord->consultations()->get();
        $labResults = $medicalRecord->labResults()->get();
        $prescriptions = $medicalRecord->prescriptions()->get();
        $labTests = $medicalRecord->labTests()->latest()->get();

        // Determine if current user can edit vitals
        $canEditVitals = $loggedInUser->id === $patientId || $loggedInUser->role === 'nurse';
        
        // Determine if current user can add documents
        $canAddDiagnosis = $loggedInUser->role === 'doctor';
        $canAddConsultation = $loggedInUser->role === 'doctor';
        $canUploadLabResult = $loggedInUser->role === 'lab_technician';
        $canAddPrescription = $loggedInUser->role === 'doctor';
        $canCreateLabTest = $loggedInUser->role === 'doctor';
        $canUploadLabTestResult = $loggedInUser->role === 'lab_technician';

        return view('medical-record', compact(
            'patient',
            'medicalRecord',
            'latestVital',
            'diagnoses',
            'consultations',
            'labResults',
            'prescriptions',
            'labTests',
            'canEditVitals',
            'canAddDiagnosis',
            'canAddConsultation',
            'canUploadLabResult',
            'canAddPrescription',
            'canCreateLabTest',
            'canUploadLabTestResult'
        ));
    }

    /**
     * Display medical record for logged-in patient.
     */
    public function showMyRecord()
    {
        $loggedInUser = session('user');
        if (!$loggedInUser) {
            return redirect('/login')->with('error', 'Please login first');
        }

        return $this->show($loggedInUser->id);
    }
}
