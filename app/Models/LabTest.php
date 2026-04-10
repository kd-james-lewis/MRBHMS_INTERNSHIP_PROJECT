<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabTest extends Model
{
    protected $fillable = [
        'medical_record_id',
        'patient_id',
        'doctor_id',
        'description',
        'status',
        'file_path',
        'file_extension',
        'mime_type',
    ];

    /**
     * Get the medical record that owns the lab test.
     */
    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    /**
     * Get the patient for the lab test.
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the doctor who requested the lab test.
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
