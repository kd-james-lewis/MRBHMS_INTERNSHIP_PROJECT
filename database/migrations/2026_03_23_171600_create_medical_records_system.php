<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create medical_records table
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id')->unique();
            $table->timestamps();
            
            // Foreign key
            $table->foreign('patient_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Create medical_record_vitals table
        Schema::create('medical_record_vitals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('medical_record_id');
            $table->string('blood_group')->nullable();
            $table->float('temperature')->nullable(); // in Celsius
            $table->string('blood_pressure')->nullable(); // e.g., "120/80"
            $table->integer('heart_rate')->nullable(); // beats per minute
            $table->integer('respiratory_rate')->nullable(); // breaths per minute
            $table->float('weight')->nullable(); // in kg
            $table->float('height')->nullable(); // in cm
            $table->float('oxygen_saturation')->nullable(); // SpO2 in %
            $table->unsignedBigInteger('recorded_by'); // User who recorded
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('medical_record_id')->references('id')->on('medical_records')->onDelete('cascade');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('cascade');
        });

        // Create medical_record_documents table
        Schema::create('medical_record_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('medical_record_id');
            $table->enum('document_type', ['diagnosis', 'consultation', 'lab_result', 'prescription']);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path'); // path to stored file
            $table->string('file_extension'); // txt, pdf, docx, jpg, png, etc.
            $table->string('mime_type');
            $table->unsignedBigInteger('created_by'); // User who created/uploaded
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('medical_record_id')->references('id')->on('medical_records')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            
            // Index
            $table->index('document_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_record_documents');
        Schema::dropIfExists('medical_record_vitals');
        Schema::dropIfExists('medical_records');
    }
};
