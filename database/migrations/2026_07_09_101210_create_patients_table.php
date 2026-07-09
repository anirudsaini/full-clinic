<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Create Patients Table
     * ==========================================================
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Patient Code
            $table->string('patient_code')->unique();

            // Patient Name
            $table->string('name');

            // Gender
            $table->enum('gender', [
                'Male',
                'Female',
                'Other'
            ]);

            // Age
            $table->integer('age');

            // Phone
            $table->string('phone', 20);

            // Email
            $table->string('email')->nullable();

            // Blood Group
            $table->string('blood_group')->nullable();

            // Address
            $table->text('address');

            // Status
            $table->boolean('status')->default(true);

            // Timestamps
            $table->timestamps();

        });
    }

    /**
     * ==========================================================
     * Drop Patients Table
     * ==========================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};