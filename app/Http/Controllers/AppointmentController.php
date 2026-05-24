<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Services\AvailabilityEngine;
use App\Services\NotificationService;
use App\Services\ReminderService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    protected $availabilityEngine;
    protected $notificationService;
    protected $reminderService;
    protected $activityLog;

    public function __construct(
        AvailabilityEngine $availabilityEngine,
        NotificationService $notificationService,
        ReminderService $reminderService,
        ActivityLogService $activityLog
    ) {
        $this->availabilityEngine = $availabilityEngine;
        $this->notificationService = $notificationService;
        $this->reminderService = $reminderService;
        $this->activityLog = $activityLog;
    }

    // ===== Admin views =====
    public function index()
    {
        $query = Appointment::with(['patient', 'doctor.user']);

        if (request('status')) $query->where('status', request('status'));
        if (request('date')) $query->whereDate('appointment_date', request('date'));
        if (request('doctor_id')) $query->where('doctor_id', request('doctor_id'));

        $appointments = $query->latest()->paginate(10);
        if (request()->wantsJson()) return response()->json($appointments);
        return view('admin.appointments-index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor.user', 'medicalRecord', 'invoice']);
        return view('admin.appointments-show', compact('appointment'));
    }

    public function destroy(Appointment $appointment)
    {
        $this->activityLog->logDelete($appointment, 'Appointment deleted by admin');
        $appointment->delete();
        return redirect()->route('admin.appointments.index')->with('success', 'Appointment deleted successfully.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled']);
        $oldStatus = $appointment->status;
        $appointment->update(['status' => $request->status]);

        if ($request->status === 'confirmed') {
            $this->notificationService->appointmentConfirmed($appointment);
            $this->reminderService->scheduleReminders($appointment);
        }

        if ($request->status === 'cancelled') {
            $appointment->update(['cancelled_at' => now(), 'cancellation_reason' => $request->reason]);
            $this->notificationService->appointmentCancelled($appointment);
            $this->availabilityEngine->notifyWaitingList(
                $appointment->doctor,
                \Carbon\Carbon::parse($appointment->appointment_date)
            );
        }

        if ($request->status === 'completed') {
            $appointment->update(['completed_at' => now()]);
            $this->createInvoice($appointment);
        }

        $this->activityLog->logUpdate($appointment, ['status' => $oldStatus], ['status' => $request->status], "Appointment status changed to {$request->status}");

        return response()->json(['message' => 'Status updated successfully', 'appointment' => $appointment->fresh()->load(['patient', 'doctor.user'])]);
    }

    protected function createInvoice(Appointment $appointment)
    {
        if (Invoice::where('appointment_id', $appointment->id)->exists()) return;
        $fee = $appointment->doctor->fee ?? 0;
        $invoice = Invoice::create([
            'patient_id' => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'subtotal' => $fee,
            'tax' => $fee * 0.1,
            'total' => $fee * 1.1,
            'paid_amount' => 0,
            'status' => 'unpaid',
            'due_date' => now()->addDays(30),
        ]);
        $invoice->items()->create([
            'description' => 'Consultation fee',
            'quantity' => 1,
            'unit_price' => $fee,
            'total' => $fee,
        ]);
        $this->notificationService->invoiceGenerated($invoice);
        $this->activityLog->logCreate($invoice, "Invoice {$invoice->invoice_number} auto-generated");
    }

    // ===== Doctor views =====
    public function doctorIndex()
    {
        $doctor = Auth::user()->doctor;
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->with('patient')->latest()->paginate(10);
        return view('doctor.appointments', compact('appointments'));
    }

    public function doctorShow(Appointment $appointment)
    {
        $this->authorizeDoctor($appointment);
        $appointment->load(['patient', 'doctor.user', 'medicalRecord']);
        return view('doctor.appointments-show', compact('appointment'));
    }

    public function doctorUpdateStatus(Request $request, Appointment $appointment)
    {
        $this->authorizeDoctor($appointment);
        $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled']);

        $oldStatus = $appointment->status;
        $appointment->update(['status' => $request->status]);

        if ($request->status === 'confirmed') {
            $this->notificationService->appointmentConfirmed($appointment);
            $this->reminderService->scheduleReminders($appointment);
        }

        if ($request->status === 'cancelled') {
            $appointment->update(['cancelled_at' => now(), 'cancellation_reason' => $request->reason]);
            $this->notificationService->appointmentCancelled($appointment);
        }

        if ($request->status === 'completed') {
            $appointment->update(['completed_at' => now()]);
            $this->createInvoice($appointment);
        }

        $this->activityLog->logUpdate($appointment, ['status' => $oldStatus], ['status' => $request->status], "Doctor updated appointment status to {$request->status}");

        return response()->json(['message' => 'Status updated', 'appointment' => $appointment->fresh()->load('patient')]);
    }

    public function doctorCheckIn(Appointment $appointment)
    {
        $this->authorizeDoctor($appointment);
        $appointment->markAsCheckedIn();
        $this->activityLog->logModelAction('checkin', $appointment, 'Patient checked in');
        return response()->json(['success' => true, 'message' => 'Patient checked in.']);
    }

    // ===== Patient views =====
    public function patientIndex()
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], self::patientDefaults());
        $appointments = Appointment::where('patient_id', $patient->id)
            ->with('doctor.user')->latest()->paginate(10);
        return view('patient.appointments', compact('appointments'));
    }

    public function patientCreate()
    {
        $doctors = Doctor::with('user')->where('is_active', true)->get();
        $specialties = Doctor::where('is_active', true)->whereNotNull('specialty')
            ->distinct()->pluck('specialty')->sort()->values();
        return view('patient.appointments-create', compact('doctors', 'specialties'));
    }

    public function getDoctorsBySpecialty(Request $request)
    {
        $specialty = $request->get('specialty');
        $query = Doctor::with('user')->where('is_active', true);
        if ($specialty && $specialty !== 'all') {
            $query->where('specialty', $specialty);
        }
        $doctors = $query->get()->map(function ($d) {
            $apptsToday = Appointment::where('doctor_id', $d->id)
                ->whereDate('appointment_date', today())->count();
            return [
                'id' => $d->id,
                'name' => $d->user->name ?? 'Unknown',
                'specialty' => $d->specialty,
                'fee' => (float)($d->fee ?? 0),
                'qualification' => $d->qualification,
                'experience_years' => $d->experience_years,
                'is_active' => $d->is_active,
                'avatar' => strtoupper(substr($d->user->name ?? 'D', 0, 1)),
                'available_today' => $apptsToday < 15,
            ];
        });
        return response()->json($doctors);
    }

    public function getTimeSlots(Request $request)
    {
        $request->validate(['doctor_id' => 'required|exists:doctors,id', 'date' => 'required|date']);

        $doctor = Doctor::findOrFail($request->doctor_id);
        $date = \Carbon\Carbon::parse($request->date);

        $slots = $this->availabilityEngine->getAvailableSlots($doctor, $date);

        return response()->json($slots);
    }

    public function patientStore(Request $request)
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], self::patientDefaults());
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'notes' => 'nullable|string',
        ]);

        $doctor = Doctor::findOrFail($request->doctor_id);
        $date = \Carbon\Carbon::parse($request->appointment_date);
        $time = \Carbon\Carbon::parse($request->appointment_time);

        $available = $this->availabilityEngine->preventDoubleBooking($doctor, $date, $time);
        if (!$available) {
            return redirect()->back()
                ->with('error', 'This time slot is already booked. Please choose another time or join the waiting list.')
                ->withInput();
        }

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $request->doctor_id,
            'user_id' => Auth::id(),
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        $this->notificationService->newBookingAlert($appointment);
        $this->notificationService->appointmentConfirmed($appointment);
        $this->reminderService->scheduleReminders($appointment);
        $this->activityLog->logCreate($appointment, "Appointment booked by patient");

        return redirect()->route('patient.appointments')->with('success', 'Appointment booked successfully.');
    }

    public function patientShow(Appointment $appointment)
    {
        $this->authorizePatient($appointment);
        $appointment->load(['doctor.user', 'medicalRecord', 'invoice']);
        return view('patient.appointments-show', compact('appointment'));
    }

    public function patientCancel(Request $request, Appointment $appointment)
    {
        $this->authorizePatient($appointment);
        $appointment->markAsCancelled($request->reason);
        $this->notificationService->appointmentCancelled($appointment);
        $this->activityLog->logModelAction('cancel', $appointment, 'Appointment cancelled by patient');

        $this->availabilityEngine->notifyWaitingList(
            $appointment->doctor,
            \Carbon\Carbon::parse($appointment->appointment_date)
        );

        return response()->json(['message' => 'Appointment cancelled successfully.']);
    }

    protected function authorizeDoctor(Appointment $appointment)
    {
        $doctor = Auth::user()->doctor;
        if ($appointment->doctor_id !== $doctor->id) abort(403);
    }

    protected function authorizePatient(Appointment $appointment)
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], self::patientDefaults());
        if ($appointment->patient_id !== $patient->id) abort(403);
    }

    private static function patientDefaults(): array
    {
        return [
            'first_name' => explode(' ', Auth::user()->name, 2)[0] ?? Auth::user()->name,
            'last_name' => explode(' ', Auth::user()->name, 2)[1] ?? '',
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone ?? '',
            'gender' => 'male',
            'blood_group' => 'O+',
        ];
    }
}
