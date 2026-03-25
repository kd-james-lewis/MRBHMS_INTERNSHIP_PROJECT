<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecordDocument extends Model
{
    protected $fillable = [
        'medical_record_id',
        'document_type',
        'title',
        'description',
        'content',
        'file_path',
        'file_extension',
        'mime_type',
        'created_by',
    ];

    /**
     * Get the medical record that owns the document.
     */
    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    /**
     * Get the user who created the document.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
