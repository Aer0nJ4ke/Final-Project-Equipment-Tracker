<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_transactions', function (Blueprint $table) {
            $table->id();

            // Employee information
            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('user_acount')
                ->nullOnDelete();

            // Equipment information
            $table->foreignId('equipment_id')
                ->nullable()
                ->constrained('equipment')
                ->nullOnDelete();

            // Transaction details
            $table->string('employee_name');
            $table->string('employee_number');
            $table->string('equipment_name');
            $table->string('equipment_code');
            $table->integer('quantity');

            // Checkout and return information
            $table->dateTime('checked_out_at');
            $table->dateTime('returned_at')->nullable();

            $table->string('status')->default('borrowed');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_transactions');
    }
};
