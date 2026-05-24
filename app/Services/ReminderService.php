<?php
namespace App\Services;

use App\Models\Appointment;
use App\Models\AppointmentReminder;
use Carbon\Carbon;

class ReminderService
{
    public function scheduleReminders(Appointment $appointment): void
    {
        $appointmentDate = Carbon::parse($appointment->appointment_date);

        $reminderTimes = [
            ['type' => '24h_before', 'scheduled_at' => $appointmentDate->copy()->subDay()],
            ['type' => '2h_before', 'scheduled_at' => $appointmentDate->copy()->subHours(2)],
        ];

        foreach ($reminderTimes as $reminder) {
            AppointmentReminder::create([
                'appointment_id' => $appointment->id,
                'type' => $reminder['type'],
                'scheduled_at' => $reminder['scheduled_at'],
                'status' => 'pending',
            ]);
        }
    }

    public function processPendingReminders(): int
    {
        $reminders = AppointmentReminder::pending()
            ->where('scheduled_at', '<=', now())
            ->get();

        $count = 0;
        $notificationService = app(NotificationService::class);

        foreach ($reminders as $reminder) {
            $appointment = $reminder->appointment;

            if (!$appointment || !in_array($appointment->status, ['pending', 'confirmed'])) {
                $reminder->update(['status' => 'cancelled']);
                continue;
            }

            $notificationService->appointmentReminder($appointment);

            try {
                $patient = $appointment->patient;
                if ($patient && $patient->email) {
                    \Mail::raw(
                        "Reminder: You have an appointment with Dr. {$appointment->doctor->user->name} on {$appointment->formatted_date} at {$appointment->formatted_time}.",
                        function ($message) use ($patient) {
                            $message->to($patient->email)
                                ->subject('Appointment Reminder');
                        }
                    );
                }
            } catch (\Exception $e) {
            }

            $reminder->markAsSent('notification_sent');
            if (!$appointment->reminder_sent) {
                $appointment->update(['reminder_sent' => true]);
            }
            $count++;
        }

        return $count;
    }

    public function getPendingCount(): int
    {
        return AppointmentReminder::pending()
            ->where('scheduled_at', '<=', now())
            ->count();
    }
}
