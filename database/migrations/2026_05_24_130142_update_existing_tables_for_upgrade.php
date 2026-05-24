<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_schedules', function (Blueprint $table) {
            $table->integer('slot_duration')->default(30);
            $table->integer('max_patients_per_slot')->default(1);
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('reminder_sent')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->index(['doctor_id', 'appointment_date', 'appointment_time']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('paid_amount', 10, 2)->default(0);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('stripe_session_id')->nullable()->unique();
            $table->string('stripe_payment_intent_id')->nullable()->unique();
            $table->string('stripe_payment_method')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('doctor_schedules', function (Blueprint $table) {
            $table->dropColumn(['slot_duration', 'max_patients_per_slot']);
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex(['doctor_id', 'appointment_date', 'appointment_time']);
            $table->dropColumn(['reminder_sent', 'checked_in_at', 'completed_at', 'cancelled_at']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('paid_amount');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['stripe_session_id', 'stripe_payment_intent_id', 'stripe_payment_method']);
        });
    }
};
