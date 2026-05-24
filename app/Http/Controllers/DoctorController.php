<?php
namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->withCount('appointments')->paginate(10);
        if (request()->wantsJson()) return response()->json($doctors);
        return view('admin.doctors-index', compact('doctors'));
    }

    public function create()
    {
        return view('admin.doctors-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'qualification' => 'nullable|string',
            'experience_years' => 'nullable|integer|min:0',
            'fee' => 'nullable|numeric|min:0',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
        ]);
        $user->assignRole('Doctor');

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'specialty' => $request->specialty,
            'license_number' => $request->license_number,
            'qualification' => $request->qualification,
            'experience_years' => $request->experience_years ?? 0,
            'fee' => $request->fee ?? 0,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Doctor created successfully', 'doctor' => $doctor]);
        }
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor created successfully.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('user');
        $doctor->loadCount('appointments');
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->with('patient')->latest()->paginate(10);
        return view('admin.doctors-show', compact('doctor', 'appointments'));
    }

    public function edit(Doctor $doctor)
    {
        $doctor->load('user');
        return view('admin.doctors-edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $doctor->user_id,
            'password' => 'nullable|string|min:8',
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'qualification' => 'nullable|string',
            'experience_years' => 'nullable|integer|min:0',
            'fee' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $doctor->user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        if ($request->filled('password')) {
            $doctor->user->update(['password' => Hash::make($request->password)]);
        }

        $doctor->update($request->only(['specialty', 'license_number', 'qualification', 'experience_years', 'fee', 'is_active']));

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Doctor updated successfully', 'doctor' => $doctor]);
        }
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        $user = $doctor->user;
        $doctor->delete();
        $user->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Doctor deleted successfully']);
        }
        return redirect()->route('admin.doctors.index')->with('success', 'Doctor deleted successfully.');
    }

    public function toggleStatus(Doctor $doctor)
    {
        $doctor->update(['is_active' => !$doctor->is_active]);
        return response()->json([
            'message' => 'Status updated successfully',
            'is_active' => $doctor->is_active,
        ]);
    }

    // ===== Doctor self-service =====
    public function schedule()
    {
        $doctor = Auth::user()->doctor;
        $schedules = $doctor->schedules()->orderBy('day_of_week')->get();
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', today())
            ->with('patient.user')
            ->orderBy('appointment_time')
            ->get();
        return view('doctor.schedule', compact('doctor', 'schedules', 'appointments'));
    }

    public function updateSchedule(Request $request)
    {
        $doctor = Auth::user()->doctor;
        $request->validate([
            'schedules' => 'required|array',
            'schedules.*.day_of_week' => 'required|string',
            'schedules.*.start_time' => 'required',
            'schedules.*.end_time' => 'required',
            'schedules.*.is_active' => 'boolean',
        ]);

        $doctor->schedules()->delete();
        foreach ($request->schedules as $schedule) {
            DoctorSchedule::create([
                'doctor_id' => $doctor->id,
                'day_of_week' => $schedule['day_of_week'],
                'start_time' => $schedule['start_time'],
                'end_time' => $schedule['end_time'],
                'is_active' => $schedule['is_active'] ?? true,
            ]);
        }

        return redirect()->route('doctor.schedule')->with('success', 'Schedule updated successfully.');
    }

    public function profile()
    {
        $doctor = Auth::user()->doctor;
        $doctor->load('user');
        return view('doctor.profile', compact('doctor'));
    }

    public function updateProfile(Request $request)
    {
        $doctor = Auth::user()->doctor;
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $doctor->user_id,
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255',
            'qualification' => 'nullable|string',
            'fee' => 'nullable|numeric|min:0',
        ]);

        $doctor->user->update($request->only(['name', 'email', 'phone']));
        $doctor->update($request->only(['specialty', 'qualification', 'fee']));

        return redirect()->route('doctor.profile')->with('success', 'Profile updated successfully.');
    }

    public function getScheduleData(Request $request)
    {
        $doctor = Auth::user()->doctor;
        $start = $request->get('start', today()->startOfWeek()->format('Y-m-d'));
        $end = $request->get('end', today()->endOfWeek()->format('Y-m-d'));

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereBetween('appointment_date', [$start, $end])
            ->with('patient.user')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'patient_name' => $a->patient?->user?->name ?? 'Unknown',
                'appointment_date' => $a->appointment_date->format('Y-m-d'),
                'appointment_time' => $a->appointment_time?->format('H:i'),
                'status' => $a->status,
                'type' => $a->type ?? 'Check-up',
                'notes' => $a->notes ?? '',
            ])
            ->groupBy('appointment_date');

        return response()->json($appointments);
    }
}
