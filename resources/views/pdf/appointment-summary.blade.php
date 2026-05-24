<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Appointment Summary</title>
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 12px; line-height: 1.6; color: #1f2937; padding: 30px; }
        .header { border-bottom: 2px solid #6366f1; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #6366f1; font-size: 22px; margin: 0; }
        .header p { color: #6b7280; margin: 2px 0; font-size: 11px; }
        .card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px; margin-bottom: 15px; }
        .card-title { font-size: 13px; font-weight: 700; color: #6366f1; margin-bottom: 8px; }
        .info-row { display: flex; padding: 3px 0; }
        .info-row .label { color: #6b7280; width: 130px; }
        .info-row .value { font-weight: 600; }
        .status { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-confirmed { background: #eef2ff; color: #4f46e5; }
        .status-completed { background: #d1fae5; color: #059669; }
        .status-cancelled { background: #fee2e2; color: #dc2626; }
        .footer { position: fixed; bottom: 20px; left: 30px; right: 30px; text-align: center; color: #9ca3af; font-size: 9px; border-top: 1px solid #e5e7eb; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Appointment Summary</h1>
        <p>ClinicMS Healthcare</p>
    </div>

    <div class="card">
        <div class="card-title">Appointment Details</div>
        <div class="info-row"><span class="label">Appointment ID:</span><span class="value">#{{ $appointment->id }}</span></div>
        <div class="info-row"><span class="label">Date:</span><span class="value">{{ $appointment->appointment_date?->format('l, F d, Y') }}</span></div>
        <div class="info-row"><span class="label">Time:</span><span class="value">{{ $appointment->appointment_time?->format('h:i A') }}</span></div>
        <div class="info-row"><span class="label">Status:</span><span class="value"><span class="status status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></span></div>
        <div class="info-row"><span class="label">Type:</span><span class="value">{{ $appointment->type ?? 'General Consultation' }}</span></div>
    </div>

    <div class="card">
        <div class="card-title">Patient Information</div>
        <div class="info-row"><span class="label">Name:</span><span class="value">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</span></div>
        <div class="info-row"><span class="label">Email:</span><span class="value">{{ $appointment->patient->email ?? 'N/A' }}</span></div>
        <div class="info-row"><span class="label">Phone:</span><span class="value">{{ $appointment->patient->phone ?? 'N/A' }}</span></div>
    </div>

    <div class="card">
        <div class="card-title">Doctor Information</div>
        <div class="info-row"><span class="label">Name:</span><span class="value">Dr. {{ $appointment->doctor->user->name ?? 'N/A' }}</span></div>
        <div class="info-row"><span class="label">Specialty:</span><span class="value">{{ $appointment->doctor->specialty ?? 'N/A' }}</span></div>
    </div>

    @if($appointment->notes)
    <div class="card">
        <div class="card-title">Notes</div>
        <div>{{ $appointment->notes }}</div>
    </div>
    @endif

    @if($medicalRecord)
    <div class="card">
        <div class="card-title">Medical Record</div>
        @if($medicalRecord->diagnosis)<div class="info-row"><span class="label">Diagnosis:</span><span class="value">{{ $medicalRecord->diagnosis }}</span></div>@endif
        @if($medicalRecord->treatment)<div class="info-row"><span class="label">Treatment:</span><span class="value">{{ $medicalRecord->treatment }}</span></div>@endif
        @if($medicalRecord->prescription)<div class="info-row"><span class="label">Prescription:</span><span class="value">{{ $medicalRecord->prescription }}</span></div>@endif
    </div>
    @endif

    @if($appointment->invoice)
    <div class="card">
        <div class="card-title">Invoice</div>
        <div class="info-row"><span class="label">Invoice #:</span><span class="value">{{ $appointment->invoice->invoice_number }}</span></div>
        <div class="info-row"><span class="label">Amount:</span><span class="value">${{ number_format($appointment->invoice->total, 2) }}</span></div>
        <div class="info-row"><span class="label">Status:</span><span class="value">{{ ucfirst($appointment->invoice->status) }}</span></div>
    </div>
    @endif

    <div class="footer">This is a computer-generated appointment summary. Generated on {{ now()->format('F d, Y h:i A') }}</div>
</body>
</html>
