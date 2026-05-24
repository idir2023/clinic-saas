@extends('layouts.app')
@section('title', 'Activity Logs')
@section('page-title', 'Activity Logs')
@section('page-subtitle', 'Audit trail of all system activities')
@section('content')

<div class="row g-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-history me-2"></i> Activity Logs</span>
            </div>
            <div class="card-body-custom p-0">
                <form method="GET" class="p-3 border-bottom" style="background:var(--gray-50);">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label form-label-sm">Action</label>
                            <select name="action" class="form-select form-premium form-select-sm">
                                <option value="">All Actions</option>
                                @foreach($actions as $action)
                                <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ ucfirst($action) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label form-label-sm">From</label>
                            <input type="date" name="date_from" class="form-control form-premium" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label form-label-sm">To</label>
                            <input type="date" name="date_to" class="form-control form-premium" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-premium btn-sm-premium w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-premium mb-0" data-no-datatable>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>Model</th>
                                <th>IP Address</th>
                                <th>Date/Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="table-avatar" style="width:28px;height:28px;font-size:0.6rem;background:linear-gradient(135deg,var(--gray-500),var(--gray-400));">
                                            {{ strtoupper(substr($log->user->name ?? '?', 0, 1)) }}
                                        </div>
                                        <span style="font-size:0.78rem;">{{ $log->user->name ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-premium badge-{{ $log->action === 'create' ? 'completed' : ($log->action === 'update' ? 'confirmed' : ($log->action === 'delete' ? 'pending' : 'pending')) }}" style="font-size:0.6rem;">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td style="font-size:0.78rem;max-width:250px;" class="text-truncate">{{ $log->description }}</td>
                                <td style="font-size:0.72rem;">
                                    @if($log->model_type)
                                    <span class="text-muted">{{ class_basename($log->model_type) }} #{{ $log->model_id }}</span>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td style="font-size:0.72rem;font-family:monospace;">{{ $log->ip_address ?? '-' }}</td>
                                <td style="font-size:0.72rem;">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fas fa-history"></i></div>
                                        <h6>No activity logs found</h6>
                                        <p>Activities will be recorded here automatically.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($logs->hasPages())
                <div class="px-3 py-3">
                    {{ $logs->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
