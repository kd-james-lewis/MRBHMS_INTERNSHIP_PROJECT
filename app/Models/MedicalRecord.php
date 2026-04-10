<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = ['patient_id'];

    /**
     * Get the patient that owns the medical record.
     */
    public function patient()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the vitals for the medical record.
     */
    public function vitals()
    {
        return $this->hasMany(MedicalRecordVital::class);
    }

    /**
     * Get the latest vital signs.
     */
    public function latestVital()
    {
        return $this->hasOne(MedicalRecordVital::class)->latest();
    }

    /**
     * Get the documents for the medical record.
     */
    public function documents()
    {
        return $this->hasMany(MedicalRecordDocument::class);
    }

    /**
     * Get diagnoses.
     */
    public function diagnoses()
    {
        return $this->documents()->where('document_type', 'diagnosis')->latest();
    }

    /**
     * Get consultations.
     */
    public function consultations()
    {
        return $this->documents()->where('document_type', 'consultation')->latest();
    }

    /**
     * Get lab results.
     */
    public function labResults()
    {
        return $this->documents()->where('document_type', 'lab_result')->latest();
    }

    /**
     * Get prescriptions.
     */
    public function prescriptions()
    {
        return $this->documents()->where('document_type', 'prescription')->latest();
    }

    /**
     * Get lab tests for the medical record.
     */
    public function labTests()
    {
        return $this->hasMany(LabTest::class);
    }
}
