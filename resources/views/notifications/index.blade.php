@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('page-subtitle', 'Stay updated with your clinic activities')
@section('content')

<div class="row g-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="card-title"><i class="fas fa-bell me-2"></i> All Notifications</span>
                <div>
                    <button class="btn btn-premium btn-ghost btn-sm-premium" onclick="markAllRead()">
                        <i class="fas fa-check-double me-1"></i> Mark All Read
                    </button>
                </div>
            </div>
            <div class="card-body-custom p-0" id="notifications-list">
                @forelse($notifications as $notification)
                <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom notification-item {{ is_null($notification->read_at) ? 'bg-primary-subtle bg-opacity-10' : '' }}" data-id="{{ $notification->id }}">
                    <div style="width:40px;height:40px;border-radius:50%;background:{{ $notification->color ?? 'var(--primary-bg)' }}20;color:{{ $notification->color ?? 'var(--primary)' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="{{ $notification->icon ?? 'fas fa-bell' }}"></i>
                    </div>
                    <div class="flex-grow-1" style="min-width:0;">
                        <a href="{{ route('notifications.show', $notification) }}" class="text-decoration-none">
                            <div class="fw-semibold" style="font-size:0.88rem;color:var(--gray-800);">{{ $notification->title }}</div>
                            <div style="font-size:0.8rem;color:var(--gray-500);" class="text-truncate">{{ $notification->message }}</div>
                        </a>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small style="color:var(--gray-400);">{{ $notification->created_at->diffForHumans() }}</small>
                            @if(is_null($notification->read_at))
                            <button class="btn btn-sm btn-link text-decoration-none p-0" onclick="markAsRead({{ $notification->id }})" style="font-size:0.72rem;color:var(--primary);">
                                <i class="fas fa-circle me-1" style="font-size:0.4rem;color:var(--primary);vertical-align:middle;"></i> Mark read
                            </button>
                            @endif
                        </div>
                    </div>
                    <div>
                        <button class="btn btn-sm btn-link text-danger p-0" onclick="deleteNotification({{ $notification->id }})" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-bell-slash"></i></div>
                    <h6>No notifications yet</h6>
                    <p>You're all caught up! Notifications will appear here.</p>
                </div>
                @endforelse

                @if($notifications->hasPages())
                <div class="px-4 py-3">
                    {{ $notifications->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function markAsRead(id) {
    $.post('{{ url('/notifications') }}/' + id + '/read', {
        _token: '{{ csrf_token() }}'
    }).done(function() {
        $('.notification-item[data-id="' + id + '"]').removeClass('bg-primary-subtle bg-opacity-10');
        location.reload();
    });
}

function markAllRead() {
    $.post('{{ route('notifications.mark-all-read') }}', {
        _token: '{{ csrf_token() }}'
    }).done(function() {
        location.reload();
    });
}

function deleteNotification(id) {
    Swal.fire({
        title: 'Delete notification?',
        text: "This cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ url('/notifications') }}/' + id,
                type: 'POST',
                data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                success: function() {
                    $('.notification-item[data-id="' + id + '"]').fadeOut(function() { $(this).remove(); });
                    showToast('Notification deleted', 'success');
                }
            });
        }
    });
}
</script>
@endpush
