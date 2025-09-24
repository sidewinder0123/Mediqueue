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
        Schema::create('clinical_records', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('note_type')->nullable();
            $table->text('author')->nullable();
            $table->string('last_updated_by')->nullable();
            $table->dateTime('last_updated')->nullable();
            $table->string('pdf_file')->nullable(); // stores path or filename of uploaded PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinical_records');
    }
};
