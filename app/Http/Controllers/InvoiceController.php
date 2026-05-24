<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index()
    {
        $query = Invoice::with('patient');
        if (request('status')) $query->where('status', request('status'));
        $invoices = $query->latest()->paginate(10);
        if (request()->wantsJson()) return response()->json($invoices);
        return view('admin.billing-index', compact('invoices'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('admin.billing-create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $subtotal = collect($request->items)->sum(fn($item) => $item['quantity'] * $item['unit_price']);
        $tax = $subtotal * 0.1;

        $invoice = Invoice::create([
            'patient_id' => $request->patient_id,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $subtotal + $tax,
            'due_date' => $request->due_date,
            'notes' => $request->notes,
            'status' => 'unpaid',
        ]);

        foreach ($request->items as $item) {
            $invoice->items()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return redirect()->route('admin.billing.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'items', 'payments', 'appointment']);
        return view('admin.billing-show', compact('invoice'));
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->items()->delete();
        $invoice->payments()->delete();
        $invoice->delete();
        return redirect()->route('admin.billing.index')->with('success', 'Invoice deleted successfully.');
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
        ]);

        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
        ]);

        $totalPaid = $invoice->payments()->sum('amount');
        if ($totalPaid >= $invoice->total) {
            $invoice->update(['status' => 'paid', 'paid_at' => now()]);
        } elseif ($totalPaid > 0) {
            $invoice->update(['status' => 'partial']);
        }

        return redirect()->route('admin.billing.show', $invoice)->with('success', 'Payment recorded successfully.');
    }

    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load(['patient', 'items']);
        $pdf = Pdf::loadView('billing.pdf', compact('invoice'));
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }

    // ===== Patient views =====
    public function patientInvoices()
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], [
            'first_name' => explode(' ', Auth::user()->name, 2)[0] ?? Auth::user()->name,
            'last_name' => explode(' ', Auth::user()->name, 2)[1] ?? '',
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone ?? '',
            'gender' => 'male',
            'blood_group' => 'O+',
        ]);
        $invoices = Invoice::where('patient_id', $patient->id)->latest()->paginate(10);
        return view('patient.billing', compact('invoices'));
    }

    public function patientShow(Invoice $invoice)
    {
        $patient = Patient::firstOrCreate(['user_id' => Auth::id()], [
            'first_name' => explode(' ', Auth::user()->name, 2)[0] ?? Auth::user()->name,
            'last_name' => explode(' ', Auth::user()->name, 2)[1] ?? '',
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone ?? '',
            'gender' => 'male',
            'blood_group' => 'O+',
        ]);
        if ($invoice->patient_id !== $patient->id) abort(403);
        $invoice->load(['items', 'payments', 'appointment.doctor.user']);
        return view('patient.billing-show', compact('invoice'));
    }
}
