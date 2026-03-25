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
            // Add content column for rich text editor
            $table->longText('content')->nullable()->after('description');
            
            // Make file_path nullable since rich text documents won't have files
            $table->string('file_path')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_record_documents', function (Blueprint $table) {
            $table->dropColumn('content');
            // Note: Cannot reliably revert nullable change, so leaving as is
        });
    }
};
