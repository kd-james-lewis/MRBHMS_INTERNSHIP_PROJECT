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
        Schema::table('medical_record_documents', function (Blueprint $table) {
            $table->string('file_path')->nullable()->change();
            $table->string('file_extension')->nullable()->change();
            $table->string('mime_type')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_record_documents', function (Blueprint $table) {
            $table->string('file_path')->nullable(false)->change();
            $table->string('file_extension')->nullable(false)->change();
            $table->string('mime_type')->nullable(false)->change();
        });
    }
};
