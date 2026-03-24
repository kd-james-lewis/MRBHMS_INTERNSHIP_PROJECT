<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedback';
    protected $fillable = ['patient_id', 'department_id', 'comment'];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
