<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Prescription</title>
    <style>
        body { font-family: 'Inter', sans-serif; font-size: 12px; line-height: 1.6; color: #1f2937; padding: 30px; }
        .header { border-bottom: 2px solid #6366f1; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #6366f1; font-size: 22px; margin: 0; }
        .header p { color: #6b7280; margin: 2px 0; font-size: 11px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 3px 0; font-size: 11px; }
        .info-table td:first-child { color: #6b7280; width: 120px; }
        .info-table td:last-child { font-weight: 600; }
        .section-title { font-size: 14px; font-weight: 700; color: #6366f1; margin: 20px 0 10px; padding-bottom: 5px; border-bottom: 1px solid #e5e7eb; }
        .prescription-box { background: #f3f4f6; padding: 12px; border-radius: 6px; margin: 10px 0; font-size: 12px; }
        .footer { position: fixed; bottom: 20px; left: 30px; right: 30px; text-align: center; color: #9ca3af; font-size: 9px; border-top: 1px solid #e5e7eb; padding-top: 8px; }
        .vitals-grid { display: flex; gap: 15px; margin: 10px 0; }
        .vital-item { background: #f3f4f6; padding: 8px 12px; border-radius: 6px; font-size: 11px; }
        .vital-item strong { display: block; font-size: 9px; color: #6b7280; text-transform: uppercase; }
        .signature { margin-top: 30px; text-align: right; }
        .signature-line { border-top: 1px solid #1f2937; width: 200px; display: inline-block; padding-top: 5px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Prescription</h1>
        <p>ClinicMS Healthcare</p>
    </div>

    <table class="info-table">
        <tr><td>Patient Name:</td><td>{{ $patient->first_name }} {{ $patient->last_name }}</td></tr>
        <tr><td>Date:</td><td>{{ $record->record_date?->format('F d, Y') }}</td></tr>
        <tr><td>Doctor:</td><td>{{ $doctor->user->name ?? 'N/A' }}</td></tr>
        @if($patient->blood_group)<tr><td>Blood Group:</td><td>{{ $patient->blood_group }}</td></tr>@endif
        @if($patient->date_of_birth)<tr><td>Date of Birth:</td><td>{{ $patient->date_of_birth->format('F d, Y') }}</td></tr>@endif
    </table>

    @if($record->vitals)
    <div class="section-title">Vital Signs</div>
    @php $vitals = json_decode($record->vitals, true) ?? []; @endphp
    @if(!empty($vitals))
    <div class="vitals-grid">
        @foreach($vitals as $key => $value)
        <div class="vital-item"><strong>{{ ucfirst($key) }}</strong> {{ $value }}</div>
        @endforeach
    </div>
    @else
    <div class="prescription-box">{{ $record->vitals }}</div>
    @endif
    @endif

    <div class="section-title">Diagnosis</div>
    <div class="prescription-box">{{ $record->diagnosis ?? 'Not specified' }}</div>

    @if($record->treatment)
    <div class="section-title">Treatment Plan</div>
    <div class="prescription-box">{{ $record->treatment }}</div>
    @endif

    @if($record->prescription)
    <div class="section-title">Prescribed Medications</div>
    <div class="prescription-box" style="white-space:pre-wrap;">{{ $record->prescription }}</div>
    @endif

    @if($record->notes)
    <div class="section-title">Additional Notes</div>
    <div class="prescription-box">{{ $record->notes }}</div>
    @endif

    <div class="signature">
        <div class="signature-line">
            Dr. {{ $doctor->user->name ?? 'N/A' }}<br>
            {{ $doctor->specialty ?? 'Physician' }}
        </div>
    </div>

    <div class="footer">This is a computer-generated prescription. Generated on {{ now()->format('F d, Y h:i A') }}</div>
</body>
</html>
