<?php
namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BillingService
{
    public function generateInvoiceNumber(): string
    {
        $prefix = 'INV-';
        $year = now()->format('Y');
        $month = now()->format('m');
        $last = Invoice::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        return $prefix . $year . $month . '-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }

    public function createInvoice($patientId, $appointmentId = null, array $items = [], $tax = 0, $notes = null): Invoice
    {
        $subtotal = collect($items)->sum(fn($item) => $item['quantity'] * $item['unit_price']);
        $total = $subtotal + $tax;

        return DB::transaction(function () use ($patientId, $appointmentId, $items, $subtotal, $tax, $total, $notes) {
            $invoice = Invoice::create([
                'patient_id' => $patientId,
                'appointment_id' => $appointmentId,
                'invoice_number' => $this->generateInvoiceNumber(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'paid_amount' => 0,
                'status' => 'unpaid',
                'due_date' => now()->addDays(30),
                'notes' => $notes,
            ]);

            foreach ($items as $item) {
                $invoice->items()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return $invoice->fresh()->load('items');
        });
    }

    public function recordPayment(Invoice $invoice, float $amount, string $method = null, string $transactionId = null, string $notes = null): Payment
    {
        return DB::transaction(function () use ($invoice, $amount, $method, $transactionId, $notes) {
            $newPaidAmount = $invoice->paid_amount + $amount;

            $payment = $invoice->payments()->create([
                'amount' => $amount,
                'payment_method' => $method ?? 'cash',
                'payment_date' => now(),
                'transaction_id' => $transactionId,
                'notes' => $notes,
            ]);

            $newStatus = $newPaidAmount >= $invoice->total ? 'paid' : 'partial';
            $paidAt = $newStatus === 'paid' ? now() : null;

            $invoice->update([
                'paid_amount' => $newPaidAmount,
                'status' => $newStatus,
                'paid_at' => $paidAt,
            ]);

            return $payment;
        });
    }

    public function processRefund(Invoice $invoice, float $amount, string $notes = null): ?Payment
    {
        if ($amount > $invoice->paid_amount) {
            return null;
        }

        return DB::transaction(function () use ($invoice, $amount, $notes) {
            $payment = $invoice->payments()->create([
                'amount' => -$amount,
                'payment_method' => 'refund',
                'payment_date' => now(),
                'notes' => $notes ?? 'Refund processed',
            ]);

            $newPaidAmount = $invoice->paid_amount - $amount;
            $newStatus = $newPaidAmount <= 0 ? 'unpaid' : 'partial';

            $invoice->update([
                'paid_amount' => max(0, $newPaidAmount),
                'status' => $newStatus,
                'paid_at' => $newPaidAmount <= 0 ? null : $invoice->paid_at,
            ]);

            return $payment;
        });
    }

    public function getInvoiceSummary(): array
    {
        return [
            'total_invoices' => Invoice::count(),
            'paid' => Invoice::where('status', 'paid')->count(),
            'unpaid' => Invoice::where('status', 'unpaid')->count(),
            'partial' => Invoice::where('status', 'partial')->count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total'),
            'outstanding' => Invoice::whereIn('status', ['unpaid', 'partial'])
                ->sum(DB::raw('total - paid_amount')),
        ];
    }
}
