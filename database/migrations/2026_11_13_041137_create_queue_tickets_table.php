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
        Schema::create('queue_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained()->cascadeOnDelete();
            $table->date('visit_date');
            $table->unsignedInteger('queue_number');
            $table->string('ticket_code', 24)->unique();
            $table->text('patient_name');
            $table->text('patient_phone');
            $table->string('patient_phone_hash');
            $table->string('status', 20)->default('waiting');
            $table->string('counter', 40)->nullable();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['clinic_id', 'visit_date', 'queue_number']);
            $table->index(['clinic_id', 'visit_date', 'status']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_tickets');
    }
};
