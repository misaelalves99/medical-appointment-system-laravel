<?php
// Caminho: database/migrations/2025_09_11_000000_create_appointments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Appointment;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->string('patient_name')->nullable();
            $table->unsignedBigInteger('doctor_id');
            $table->string('doctor_name')->nullable();
            $table->dateTime('appointment_date');
            $table->tinyInteger('status')->default(Appointment::STATUS_SCHEDULED);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
