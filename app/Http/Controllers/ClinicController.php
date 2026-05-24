<?php
namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\WorkingHour;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClinicController extends Controller
{
    public function index()
    {
        $clinics = Clinic::withCount(['patients', 'doctors', 'appointments'])->paginate(10);
        if (request()->wantsJson()) {
            return response()->json($clinics);
        }
        return view('clinics.index', compact('clinics'));
    }

    public function create()
    {
        return view('clinics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
        $clinic = Clinic::create($validated);

        // Default working hours
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($days as $day) {
            WorkingHour::create([
                'clinic_id' => $clinic->id,
                'day_of_week' => $day,
                'start_time' => in_array($day, ['Saturday', 'Sunday']) ? null : '09:00:00',
                'end_time' => in_array($day, ['Saturday', 'Sunday']) ? null : '17:00:00',
                'is_active' => !in_array($day, ['Saturday', 'Sunday']),
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Clinic created successfully', 'clinic' => $clinic]);
        }
        return redirect()->route('admin.clinics.index')->with('success', 'Clinic created successfully.');
    }

    public function show(Clinic $clinic)
    {
        $clinic->loadCount(['patients', 'doctors', 'appointments']);
        $clinic->load(['workingHours' => function($q) { $q->where('is_active', true); }]);
        return view('clinics.show', compact('clinic'));
    }

    public function edit(Clinic $clinic)
    {
        $clinic->load('workingHours');
        return view('clinics.edit', compact('clinic'));
    }

    public function update(Request $request, Clinic $clinic)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $clinic->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Clinic updated successfully', 'clinic' => $clinic]);
        }
        return redirect()->route('admin.clinics.index')->with('success', 'Clinic updated successfully.');
    }

    public function destroy(Clinic $clinic)
    {
        $clinic->delete();
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Clinic deleted successfully']);
        }
        return redirect()->route('admin.clinics.index')->with('success', 'Clinic deleted successfully.');
    }

    public function assignUsers(Request $request, Clinic $clinic)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|string',
        ]);

        $clinic->users()->attach($request->user_id, ['role' => $request->role]);
        return response()->json(['message' => 'User assigned successfully']);
    }

    public function removeUser(Clinic $clinic, User $user)
    {
        $clinic->users()->detach($user->id);
        return response()->json(['message' => 'User removed from clinic']);
    }

    public function updateWorkingHours(Request $request, Clinic $clinic)
    {
        $request->validate([
            'working_hours' => 'required|array',
            'working_hours.*.id' => 'nullable|exists:working_hours,id',
            'working_hours.*.day_of_week' => 'required|string',
            'working_hours.*.start_time' => 'nullable',
            'working_hours.*.end_time' => 'nullable',
            'working_hours.*.is_active' => 'boolean',
        ]);

        foreach ($request->working_hours as $wh) {
            WorkingHour::updateOrCreate(
                ['id' => $wh['id'] ?? null, 'clinic_id' => $clinic->id],
                [
                    'day_of_week' => $wh['day_of_week'],
                    'start_time' => $wh['start_time'] ?? null,
                    'end_time' => $wh['end_time'] ?? null,
                    'is_active' => $wh['is_active'] ?? false,
                ]
            );
        }

        return response()->json(['message' => 'Working hours updated successfully']);
    }

    public function select()
    {
        $clinics = auth()->user()->clinics;
        return view('clinics.select', compact('clinics'));
    }

    public function switchClinic(Request $request, Clinic $clinic)
    {
        $user = auth()->user();
        if (!$user->clinics->contains($clinic->id)) {
            abort(403);
        }
        $user->clinics()->updateExistingPivot($user->clinics->pluck('id')->toArray(), ['is_current' => false]);
        $user->clinics()->updateExistingPivot($clinic->id, ['is_current' => true]);
        session(['current_clinic' => $clinic]);
        return redirect()->route('clinic.dashboard')->with('success', 'Switched to ' . $clinic->name);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $clinics = Clinic::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('city', 'like', "%{$query}%");
            })->paginate(10);

        if ($request->wantsJson()) {
            return response()->json($clinics);
        }
        return view('clinics.index', compact('clinics'));
    }
}
