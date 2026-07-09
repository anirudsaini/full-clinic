<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ==========================================================
     * Create Doctors Table
     * ==========================================================
     */
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {

            // Primary Key
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | User Relation
            |--------------------------------------------------------------------------
            | Every doctor will have one login account in users table.
            */
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Doctor Information
            |--------------------------------------------------------------------------
            */

            // Doctor Unique Code
            $table->string('doctor_code')->unique();

            // Mobile Number
            $table->string('phone',20);

            // Doctor Specialization
            $table->string('specialization');

            // Qualification
            $table->string('qualification');

            // Experience (Years)
            $table->integer('experience');

            // Consultation Fee
            $table->decimal('consultation_fee',10,2);

            // Address
            $table->text('address')->nullable();

            // Doctor Status
            $table->boolean('status')->default(true);

            // Timestamps
            $table->timestamps();

        });
    }

    /**
     * ==========================================================
     * Drop Doctors Table
     * ==========================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};