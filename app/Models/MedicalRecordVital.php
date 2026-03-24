<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecordVital extends Model
{
    protected $fillable = [
        'medical_record_id',
        'blood_group',
        'temperature',
        'blood_pressure',
        'heart_rate',
        'respiratory_rate',
        'weight',
        'height',
        'oxygen_saturation',
        'recorded_by',
    ];

    /**
     * Get the medical record that owns the vital.
     */
    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    /**
     * Get the user who recorded the vital.
     */
    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by', 'id');
    }
}
