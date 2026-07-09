<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Create Front Desks Table
     * ==========================================================
     */
    public function up(): void
    {
        Schema::create('front_desks', function (Blueprint $table) {

            // Primary Key
            $table->id();

            // Login User Relation
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Employee Code
            $table->string('employee_code')->unique();

            // Mobile Number
            $table->string('phone',20);

            // Address
            $table->text('address')->nullable();

            // Status
            $table->boolean('status')->default(true);

            // Timestamps
            $table->timestamps();

        });
    }

    /**
     * ==========================================================
     * Drop Front Desks Table
     * ==========================================================
     */
    public function down(): void
    {
        Schema::dropIfExists('front_desks');
    }
};