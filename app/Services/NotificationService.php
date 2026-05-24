<?php
namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public function sendToUser(User $user, string $type, string $title, string $message, string $icon = null, string $color = null, string $link = null): Notification
    {
        return Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $icon ?? 'fas fa-bell',
            'color' => $color ?? '#6366f1',
            'link' => $link,
        ]);
    }

    public function sendToRole(string $role, string $type, string $title, string $message, string $icon = null, string $color = null, string $link = null): void
    {
        $users = User::role($role)->get();
        foreach ($users as $user) {
            $this->sendToUser($user, $type, $title, $message, $icon, $color, $link);
        }
    }

    public function appointmentConfirmed($appointment): void
    {
        $patient = $appointment->patient;
        if ($patient && $patient->user) {
            $this->sendToUser(
                $patient->user,
                'appointment_confirmed',
                'Appointment Confirmed',
                "Your appointment with Dr. {$appointment->doctor->user->name} on {$appointment->formatted_date} at {$appointment->formatted_time} has been confirmed.",
                'fas fa-check-circle',
                '#10b981',
                route('patient.appointments.show', $appointment)
            );
        }
    }

    public function appointmentCancelled($appointment): void
    {
        $doctor = $appointment->doctor;
        if ($doctor && $doctor->user) {
            $this->sendToUser(
                $doctor->user,
                'appointment_cancelled',
                'Appointment Cancelled',
                "Appointment with {$appointment->patient->first_name} {$appointment->patient->last_name} on {$appointment->formatted_date} at {$appointment->formatted_time} has been cancelled.",
                'fas fa-times-circle',
                '#ef4444',
                route('doctor.appointments.show', $appointment)
            );
        }

        $patient = $appointment->patient;
        if ($patient && $patient->user) {
            $this->sendToUser(
                $patient->user,
                'appointment_cancelled',
                'Your Appointment Was Cancelled',
                "Your appointment with Dr. {$appointment->doctor->user->name} on {$appointment->formatted_date} at {$appointment->formatted_time} was cancelled.",
                'fas fa-times-circle',
                '#ef4444',
                route('patient.appointments')
            );
        }
    }

    public function newBookingAlert($appointment): void
    {
        $admins = User::role('Admin')->get();
        foreach ($admins as $admin) {
            $this->sendToUser(
                $admin,
                'new_booking',
                'New Appointment Booking',
                "{$appointment->patient->first_name} {$appointment->patient->last_name} booked with Dr. {$appointment->doctor->user->name} on {$appointment->formatted_date}.",
                'fas fa-calendar-plus',
                '#6366f1',
                route('admin.appointments.show', $appointment)
            );
        }
    }

    public function appointmentReminder($appointment): void
    {
        $patient = $appointment->patient;
        if ($patient && $patient->user) {
            $this->sendToUser(
                $patient->user,
                'appointment_reminder',
                'Appointment Reminder',
                "Reminder: You have an appointment with Dr. {$appointment->doctor->user->name} on {$appointment->formatted_date} at {$appointment->formatted_time}.",
                'fas fa-bell',
                '#f59e0b',
                route('patient.appointments.show', $appointment)
            );
        }
    }

    public function invoiceGenerated($invoice): void
    {
        $patient = $invoice->patient;
        if ($patient && $patient->user) {
            $this->sendToUser(
                $patient->user,
                'invoice_generated',
                'New Invoice',
                "Invoice #{$invoice->invoice_number} for \${$invoice->total} has been generated.",
                'fas fa-file-invoice-dollar',
                '#8b5cf6',
                route('patient.billing.show', $invoice)
            );
        }
    }

    public function newMessage($message): void
    {
        $this->sendToUser(
            $message->receiver,
            'new_message',
            'New Message',
            "You have a new message from {$message->sender->name}.",
            'fas fa-envelope',
            '#3b82f6',
            route('messages.conversation', $message->sender)
        );
    }

    public function markAsRead(Notification $notification): void
    {
        $notification->markAsRead();
    }

    public function getUnreadCount(User $user): int
    {
        return $user->notifications()->whereNull('read_at')->count();
    }

    public function getRecent(User $user, int $limit = 10)
    {
        return $user->notifications()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function markAllAsRead(User $user): void
    {
        $user->notifications()->whereNull('read_at')->update(['read_at' => now()]);
    }
}
