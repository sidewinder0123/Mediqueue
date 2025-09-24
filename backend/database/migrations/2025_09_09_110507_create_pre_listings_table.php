<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pre_listings', function (Blueprint $table) {
            $table->id();
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name');
            $table->string('address');
            $table->string('contact_number');
            $table->string('sex');
            $table->string('civil_status');
            $table->string('spouse_name')->nullable();
            $table->string('date_of_birth');
            $table->string('age');
            $table->string('birthplace');
            $table->string('nationality');
            $table->string('religion');
            $table->string('occupation');
            $table->string('employer')->nullable();
            $table->string('employer_address')->nullable();
            $table->string('employer_contact')->nullable();
            $table->string('father_name')->nullable();
            $table->string('father_address')->nullable();
            $table->string('father_occupation')->nullable();
            $table->string('mother_maiden_name')->nullable();
            $table->string('mother_address')->nullable();
            $table->string('mother_occupation')->nullable();
            $table->string('reason');
            $table->enum('health_insurance', ['PhilHealth', 'Non-PhilHealth'])->nullable();
            $table->string('status')->default('pending'); // pending | confirmed
            $table->string('queue_number')->nullable();  // only filled on confirm
            $table->string('type')->default('pre-listing'); // pre-listing | walk-in
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pre_listings');
    }
};
