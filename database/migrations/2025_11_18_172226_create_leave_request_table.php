<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('leave_type', ['tahunan', 'sakit']);
            $table->date('request_date')->default(now());
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_days');
            $table->text('reason');
            $table->string('address_during_leave');
            $table->string('emergency_contact');
            $table->string('doctor_note')->nullable();
            $table->enum('status', ['pending', 'approved_by_leader', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->text('rejection_note')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};