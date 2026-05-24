<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waiting_list', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->date('preferred_date');
            $table->string('preferred_time')->nullable();
            $table->string('status')->default('waiting');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['doctor_id', 'preferred_date', 'status']);
            $table->unique(['patient_id', 'doctor_id', 'preferred_date', 'status'], 'waiting_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waiting_list');
    }
};
