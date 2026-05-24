@extends('layouts.app')
@section('title', 'Waiting List')
@section('page-title', 'Waiting List')
@section('page-subtitle', 'Manage patients waiting for appointments')
@section('content')

<div class="row g-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-clock me-2"></i> Waiting List</span>
                <span class="badge-premium badge-pending">{{ $waitingList->total() }} waiting</span>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table table-premium mb-0" data-no-datatable>
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Preferred Date</th>
                                <th>Preferred Time</th>
                                <th>Status</th>
                                <th>Requested</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($waitingList as $entry)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="table-avatar" style="background:linear-gradient(135deg,#14b8a6,#2dd4bf);">
                                            {{ substr($entry->patient->first_name ?? '?',0,1) }}{{ substr($entry->patient->last_name ?? '',0,1) }}
                                        </div>
                                        <span class="fw-semibold" style="font-size:0.8rem;">{{ $entry->patient->first_name }} {{ $entry->patient->last_name }}</span>
                                    </div>
                                </td>
                                <td style="font-size:0.78rem;">{{ $entry->doctor->user->name ?? 'N/A' }}</td>
                                <td style="font-size:0.78rem;">{{ \Carbon\Carbon::parse($entry->preferred_date)->format('M d, Y') }}</td>
                                <td style="font-size:0.78rem;">{{ $entry->preferred_time ?? 'Any' }}</td>
                                <td>
                                    <span class="badge-premium badge-{{ $entry->status === 'waiting' ? 'pending' : 'completed' }}">
                                        {{ ucfirst($entry->status) }}
                                    </span>
                                </td>
                                <td style="font-size:0.72rem;">{{ $entry->created_at->diffForHumans() }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if($entry->status === 'waiting')
                                        <button class="btn btn-soft-success btn-sm" onclick="notifyPatient({{ $entry->id }})" title="Notify">
                                            <i class="fas fa-bell"></i>
                                        </button>
                                        @endif
                                        <button class="btn btn-soft-danger btn-sm" onclick="removeEntry({{ $entry->id }})" title="Remove">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fas fa-clock"></i></div>
                                        <h6>No patients on the waiting list</h6>
                                        <p>The waiting list is empty.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($waitingList->hasPages())
                <div class="px-3 py-3">
                    {{ $waitingList->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function notifyPatient(id) {
    Swal.fire({
        title: 'Notify patient?',
        text: 'This will send a notification to the patient about available slots.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        confirmButtonText: 'Notify'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('{{ url('/admin/waiting-list') }}/' + id + '/notify', {
                _token: '{{ csrf_token() }}'
            }).done(function(res) {
                showToast(res.message, 'success');
                location.reload();
            });
        }
    });
}

function removeEntry(id) {
    Swal.fire({
        title: 'Remove from waiting list?',
        text: "This action cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Remove'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ url('/admin/waiting-list') }}/' + id,
                type: 'POST',
                data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                success: function() { showToast('Entry removed.', 'success'); location.reload(); }
            });
        }
    });
}
</script>
@endpush
