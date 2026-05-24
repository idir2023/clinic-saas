<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #1e293b; line-height: 1.5; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #4f46e5; }
        .brand h1 { font-size: 22px; color: #4f46e5; font-weight: 800; letter-spacing: -0.5px; }
        .brand span { color: #1e293b; }
        .invoice-title { text-align: right; }
        .invoice-title h2 { font-size: 18px; color: #4f46e5; }
        .invoice-title p { color: #64748b; margin: 2px 0; }
        .details { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .details .box { width: 48%; }
        .details h4 { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; margin-bottom: 5px; }
        .details p { margin: 2px 0; }
        .details .name { font-weight: 700; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        thead th { background: #f8fafc; color: #64748b; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; padding: 10px 12px; text-align: left; border-bottom: 2px solid #e2e8f0; }
        tbody td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; }
        tfoot td { padding: 6px 12px; text-align: right; }
        .total-row { font-weight: 700; font-size: 14px; }
        .paid-row { color: #059669; }
        .balance-row { color: #dc2626; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center; color: #94a3b8; font-size: 10px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 10px; font-weight: 600; }
        .badge-paid { background: #d1fae5; color: #065f46; }
        .badge-unpaid { background: #fee2e2; color: #991b1b; }
        .badge-partial { background: #fef3c7; color: #92400e; }
        .notes { margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 6px; }
        .notes h5 { font-size: 10px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        @media print { body { padding: 0; } }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">
            <h1>Clinic<span>MS</span></h1>
        </div>
        <div class="invoice-title">
            <h2>INVOICE</h2>
            <p><strong>{{ $invoice->invoice_number }}</strong></p>
            <p>Date: {{ $invoice->created_at?->format('M d, Y') }}</p>
            <p>Due: {{ $invoice->due_date?->format('M d, Y') ?? 'N/A' }}</p>
            <p style="margin-top: 5px;"><span class="badge badge-{{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span></p>
        </div>
    </div>

    <div class="details">
        <div class="box">
            <h4>Bill To</h4>
            <p class="name">{{ $invoice->patient->first_name ?? '' }} {{ $invoice->patient->last_name ?? '' }}</p>
            <p>{{ $invoice->patient->email ?? '' }}</p>
            <p>{{ $invoice->patient->phone ?? '' }}</p>
        </div>
        <div class="box" style="text-align: right;">
            <h4>Invoice Details</h4>
            <p>Status: <strong>{{ ucfirst($invoice->status) }}</strong></p>
            <p>Total: <strong>${{ number_format($invoice->total, 2) }}</strong></p>
            <p>Paid: <strong>${{ number_format($invoice->payments->sum('amount'), 2) }}</strong></p>
            @if(($invoice->total - $invoice->payments->sum('amount')) > 0)
            <p>Balance Due: <strong style="color: #dc2626;">${{ number_format($invoice->total - $invoice->payments->sum('amount'), 2) }}</strong></p>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr><th style="width: 50%;">Description</th><th style="width: 15%;">Quantity</th><th style="width: 20%;">Unit Price</th><th style="width: 15%;">Total</th></tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr><td>{{ $item->description }}</td><td>{{ $item->quantity }}</td><td>${{ number_format($item->unit_price, 2) }}</td><td style="text-align: right;">${{ number_format($item->total, 2) }}</td></tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="3">Subtotal</td><td>${{ number_format($invoice->subtotal, 2) }}</td></tr>
            <tr><td colspan="3">Tax</td><td>${{ number_format($invoice->tax, 2) }}</td></tr>
            <tr class="total-row"><td colspan="3">Total</td><td>${{ number_format($invoice->total, 2) }}</td></tr>
            <tr class="paid-row"><td colspan="3">Paid</td><td>${{ number_format($invoice->payments->sum('amount'), 2) }}</td></tr>
            @if(($invoice->total - $invoice->payments->sum('amount')) > 0)
            <tr class="balance-row"><td colspan="3">Balance Due</td><td>${{ number_format($invoice->total - $invoice->payments->sum('amount'), 2) }}</td></tr>
            @endif
        </tfoot>
    </table>

    @if($invoice->notes)
    <div class="notes"><h5>Notes</h5><p>{{ $invoice->notes }}</p></div>
    @endif

    <div class="footer">
        <p>Thank you for your business!</p>
        <p style="margin-top: 5px; font-size: 8px;">Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
    </div>
</body>
</html>
