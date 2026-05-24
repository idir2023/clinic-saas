<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function prescription(MedicalRecord $medicalRecord)
    {
        $this->authorize('view', $medicalRecord);

        $pdf = Pdf::loadView('pdf.prescription', [
            'record' => $medicalRecord,
            'patient' => $medicalRecord->patient,
            'doctor' => $medicalRecord->doctor,
        ]);

        $filename = 'prescription-' . $medicalRecord->patient->first_name . '-' . $medicalRecord->record_date->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }

    public function appointmentSummary(Appointment $appointment)
    {
        $pdf = Pdf::loadView('pdf.appointment-summary', [
            'appointment' => $appointment,
            'medicalRecord' => $appointment->medicalRecord,
        ]);

        $filename = 'appointment-' . $appointment->id . '-summary.pdf';
        return $pdf->download($filename);
    }

    public function medicalReport(Patient $patient)
    {
        $records = $patient->medicalRecords()
            ->with('doctor.user')
            ->orderBy('record_date', 'desc')
            ->get();

        $pdf = Pdf::loadView('pdf.medical-report', [
            'patient' => $patient,
            'records' => $records,
        ]);

        $filename = 'medical-report-' . $patient->first_name . '-' . $patient->last_name . '.pdf';
        return $pdf->download($filename);
    }

    public function invoice(Invoice $invoice)
    {
        $pdf = Pdf::loadView('billing.pdf', [
            'invoice' => $invoice->load('items', 'patient', 'payments'),
        ]);

        $filename = 'invoice-' . $invoice->invoice_number . '.pdf';
        return $pdf->download($filename);
    }

    public function patientInvoice(Invoice $invoice)
    {
        if ($invoice->patient->user_id !== auth()->id()) {
            abort(403);
        }
        return $this->invoice($invoice);
    }
}
