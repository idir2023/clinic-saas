<?php
namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\MedicalRecord;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Http\Requests\StorePatientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::withCount(['appointments', 'medicalRecords'])->paginate(10);
        if (request()->wantsJson()) return response()->json($patients);
        return view('admin.patients-index', compact('patients'));
    }

    public function show(Patient $patient)
    {
        $patient->load(['appointments' => function($q) {
            $q->with(['doctor.user', 'medicalRecord'])->latest();
        }, 'medicalRecords' => function($q) {
            $q->with('doctor.user')->latest();
        }, 'invoices' => function($q) {
            $q->latest();
        }]);
        return view('admin.patients-show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('admin.patients-edit', compact('patient'));
    }

    public function update(StorePatientRequest $request, Patient $patient)
    {
        $data = $request->validated();
        if ($request->hasFile('avatar')) {
            if ($patient->avatar) Storage::disk('public')->delete($patient->avatar);
            $data['avatar'] = $request->file('avatar')->store('patients/avatars', 'public');
        }
        $patient->update($data);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Patient updated successfully', 'patient' => $patient]);
        }
        return redirect()->route('admin.patients.index')->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        if ($patient->avatar) Storage::disk('public')->delete($patient->avatar);
        $patient->delete();
        return redirect()->route('admin.patients.index')->with('success', 'Patient deleted successfully.');
    }

    // ===== Doctor views =====
    public function doctorPatients()
    {
        $doctor = Auth::user()->doctor;
        $patientIds = Appointment::where('doctor_id', $doctor->id)
            ->distinct()->pluck('patient_id');
        $patients = Patient::whereIn('id', $patientIds)->withCount('appointments')->paginate(10);
        return view('doctor.patients', compact('patients'));
    }

    public function doctorShow(Patient $patient)
    {
        $doctor = Auth::user()->doctor;
        $patient->load(['medicalRecords' => function($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id)->with('doctor.user')->latest();
        }, 'appointments' => function($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id)->with('doctor.user')->latest();
        }]);
        return view('doctor.patients-show', compact('patient'));
    }

    // ===== Patient self-service =====
    public function patientRecords()
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], [
            'first_name' => explode(' ', Auth::user()->name, 2)[0] ?? Auth::user()->name,
            'last_name' => explode(' ', Auth::user()->name, 2)[1] ?? '',
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone ?? '',
            'gender' => 'male',
            'blood_group' => 'O+',
        ]);
        $records = MedicalRecord::where('patient_id', $patient->id)
            ->with('doctor.user')->latest()->get();
        return view('patient.medical-records', compact('records'));
    }

    public function patientPrescriptions()
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], [
            'first_name' => explode(' ', Auth::user()->name, 2)[0] ?? Auth::user()->name,
            'last_name' => explode(' ', Auth::user()->name, 2)[1] ?? '',
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone ?? '',
            'gender' => 'male',
            'blood_group' => 'O+',
        ]);
        $prescriptions = MedicalRecord::where('patient_id', $patient->id)
            ->whereNotNull('prescription')
            ->with('doctor.user')->latest()->get();
        return view('patient.prescriptions', compact('prescriptions'));
    }

    public function patientProfile()
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], [
            'first_name' => explode(' ', Auth::user()->name, 2)[0] ?? Auth::user()->name,
            'last_name' => explode(' ', Auth::user()->name, 2)[1] ?? '',
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone ?? '',
            'gender' => 'male',
            'blood_group' => 'O+',
        ]);
        return view('patient.profile', compact('patient'));
    }

    public function updateProfile(Request $request)
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], [
            'first_name' => explode(' ', Auth::user()->name, 2)[0] ?? Auth::user()->name,
            'last_name' => explode(' ', Auth::user()->name, 2)[1] ?? '',
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone ?? '',
            'gender' => 'male',
            'blood_group' => 'O+',
        ]);
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
        ]);
        $patient->update($data);
        return redirect()->route('patient.profile')->with('success', 'Profile updated successfully.');
    }

    public function storeMedicalRecord(Request $request, Patient $patient)
    {
        $doctor = Auth::user()->doctor;
        $data = $request->validate([
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'prescription' => 'nullable|string',
            'notes' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'vitals' => 'nullable|string',
            'record_date' => 'required|date',
        ]);
        $data['doctor_id'] = $doctor->id;
        $data['patient_id'] = $patient->id;
        $data['appointment_id'] = $request->appointment_id;

        $record = MedicalRecord::create($data);

        return response()->json(['message' => 'Medical record added successfully', 'record' => $record]);
    }

    public function timeline(Patient $patient)
    {
        $patient->load(['appointments.doctor.user', 'medicalRecords']);
        return view('admin.patients-timeline', compact('patient'));
    }

    public function doctorTimeline(Patient $patient)
    {
        $doctor = Auth::user()->doctor;
        $patient->load(['appointments' => function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        }, 'medicalRecords' => function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        }]);
        return view('doctor.patients-timeline', compact('patient'));
    }

    public function patientTimeline()
    {
        $patient = Patient::where('user_id', Auth::id())->firstOrFail();
        $patient->load(['appointments.doctor.user', 'medicalRecords']);
        return view('patient.timeline', compact('patient'));
    }
}
