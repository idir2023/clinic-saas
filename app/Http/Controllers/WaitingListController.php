<?php
namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\WaitingList;
use App\Services\AvailabilityEngine;
use Illuminate\Http\Request;

class WaitingListController extends Controller
{
    protected $availabilityEngine;

    public function __construct(AvailabilityEngine $availabilityEngine)
    {
        $this->availabilityEngine = $availabilityEngine;
    }

    public function index()
    {
        $query = WaitingList::with(['patient', 'doctor.user']);

        if (auth()->user()->hasRole('Doctor')) {
            $doctor = auth()->user()->doctor;
            if ($doctor) {
                $query->where('doctor_id', $doctor->id);
            }
        }

        $waitingList = $query->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.waiting-list', compact('waitingList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'nullable',
            'notes' => 'nullable|string|max:500',
        ]);

        $patient = Patient::where('user_id', auth()->id())->first();
        if (!$patient) {
            return response()->json(['success' => false, 'message' => 'Patient profile not found.'], 404);
        }

        $entry = $this->availabilityEngine->addToWaitingList(
            $patient->id,
            $request->doctor_id,
            $request->preferred_date,
            $request->preferred_time,
            $request->notes
        );

        return response()->json([
            'success' => true,
            'message' => 'You have been added to the waiting list.',
            'entry' => $entry,
        ]);
    }

    public function notify(WaitingList $waitingList)
    {
        $doctor = $waitingList->doctor;
        $date = \Carbon\Carbon::parse($waitingList->preferred_date);
        $notified = $this->availabilityEngine->notifyWaitingList($doctor, $date);

        return response()->json([
            'success' => true,
            'message' => count($notified) . ' patient(s) notified.',
            'count' => count($notified),
        ]);
    }

    public function destroy(WaitingList $waitingList)
    {
        $waitingList->delete();
        return response()->json(['success' => true, 'message' => 'Entry removed.']);
    }

    public function markNotified(WaitingList $waitingList)
    {
        $waitingList->update(['status' => 'notified']);
        return response()->json(['success' => true, 'message' => 'Marked as notified.']);
    }
}
