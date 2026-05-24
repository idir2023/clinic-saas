<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Medical Report - {{ $patient->first_name }} {{ $patient->last_name }}</title>
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 11px; line-height: 1.6; color: #1f2937; padding: 25px; }
        .header { border-bottom: 2px solid #6366f1; padding-bottom: 12px; margin-bottom: 18px; }
        .header h1 { color: #6366f1; font-size: 20px; margin: 0; }
        .header p { color: #6b7280; margin: 2px 0; font-size: 10px; }
        .patient-info { background: #f9fafb; padding: 12px; border-radius: 6px; margin-bottom: 20px; }
        .patient-info table { width: 100%; }
        .patient-info td { padding: 2px 8px; font-size: 10px; }
        .patient-info td:first-child { color: #6b7280; width: 100px; }
        .patient-info td:last-child { font-weight: 600; }
        .section-title { font-size: 13px; font-weight: 700; color: #6366f1; margin: 18px 0 8px; padding-bottom: 4px; border-bottom: 1px solid #e5e7eb; }
        .record-entry { border-left: 3px solid #6366f1; padding: 8px 12px; margin: 8px 0; background: #f9fafb; border-radius: 0 6px 6px 0; }
        .record-date { font-size: 10px; color: #6b7280; }
        .record-doctor { font-size: 10px; color: #4f46e5; font-weight: 600; }
        .label { font-weight: 600; font-size: 10px; color: #374151; display: block; margin-top: 4px; }
        .value { font-size: 10px; color: #4b5563; margin-left: 10px; }
        .footer { position: fixed; bottom: 20px; left: 25px; right: 25px; text-align: center; color: #9ca3af; font-size: 8px; border-top: 1px solid #e5e7eb; padding-top: 6px; }
        .page-break { page-break-before: always; }
        .summary-stats { display: flex; gap: 10px; margin: 10px 0; }
        .stat-box { flex: 1; background: #f3f4f6; padding: 8px; border-radius: 6px; text-align: center; }
        .stat-box .num { font-size: 16px; font-weight: 700; color: #6366f1; }
        .stat-box .lbl { font-size: 8px; color: #6b7280; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Medical Report</h1>
        <p>ClinicMS Healthcare &mdash; Confidential Patient Document</p>
    </div>

    <div class="patient-info">
        <table>
            <tr><td>Patient Name:</td><td>{{ $patient->first_name }} {{ $patient->last_name }}</td></tr>
            <tr><td>Date of Birth:</td><td>{{ $patient->date_of_birth?->format('F d, Y') ?? 'N/A' }}</td></tr>
            <tr><td>Gender:</td><td>{{ ucfirst($patient->gender ?? 'N/A') }}</td></tr>
            <tr><td>Blood Group:</td><td>{{ $patient->blood_group ?? 'N/A' }}</td></tr>
            <tr><td>Email:</td><td>{{ $patient->email ?? 'N/A' }}</td></tr>
            <tr><td>Phone:</td><td>{{ $patient->phone ?? 'N/A' }}</td></tr>
            @if($patient->allergies)
            <tr><td>Allergies:</td><td style="color:#dc2626;">{{ $patient->allergies }}</td></tr>
            @endif
        </table>
    </div>

    <div class="summary-stats">
        <div class="stat-box"><div class="num">{{ $records->count() }}</div><div class="lbl">Total Visits</div></div>
        <div class="stat-box"><div class="num">{{ $records->whereNotNull('diagnosis')->count() }}</div><div class="lbl">Diagnoses</div></div>
        <div class="stat-box"><div class="num">{{ $records->whereNotNull('prescription')->count() }}</div><div class="lbl">Prescriptions</div></div>
    </div>

    @if($patient->medical_history)
    <div class="section-title">Medical History</div>
    <div style="background:#fef3c7;padding:8px 12px;border-radius:6px;font-size:10px;">{{ $patient->medical_history }}</div>
    @endif

    <div class="section-title">Visit History</div>
    @forelse($records as $record)
    <div class="record-entry">
        <div class="record-date">{{ $record->record_date?->format('F d, Y') }}</div>
        <div class="record-doctor">Dr. {{ $record->doctor->user->name ?? 'N/A' }} &mdash; {{ $record->doctor->specialty ?? 'General' }}</div>

        @if($record->symptoms)
        <span class="label">Symptoms:</span>
        <span class="value">{{ $record->symptoms }}</span>
        @endif

        @if($record->diagnosis)
        <span class="label">Diagnosis:</span>
        <span class="value">{{ $record->diagnosis }}</span>
        @endif

        @if($record->treatment)
        <span class="label">Treatment:</span>
        <span class="value">{{ $record->treatment }}</span>
        @endif

        @if($record->prescription)
        <span class="label">Prescription:</span>
        <span class="value" style="white-space:pre-wrap;">{{ $record->prescription }}</span>
        @endif

        @if($record->vitals)
        <span class="label">Vitals:</span>
        <span class="value">{{ $record->vitals }}</span>
        @endif

        @if($record->notes)
        <span class="label">Notes:</span>
        <span class="value">{{ $record->notes }}</span>
        @endif
    </div>
    @empty
    <div style="text-align:center;padding:20px;color:#9ca3af;">No medical records found.</div>
    @endforelse

    <div class="footer">This is a computer-generated medical report. Generated on {{ now()->format('F d, Y h:i A') }} | Confidential</div>
</body>
</html>
