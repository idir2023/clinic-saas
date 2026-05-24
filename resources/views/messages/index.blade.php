@extends('layouts.app')
@section('title', 'Messages')
@section('page-title', 'Messages')
@section('page-subtitle', 'Communicate with your healthcare team')
@section('content')

<div class="row g-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-comments me-2"></i> Conversations</span>
                <span class="badge-premium badge-confirmed" id="total-unread">{{ $conversationUsers->sum('unread_count') }}</span>
            </div>
            <div class="card-body-custom p-0" id="contacts-list">
                @forelse($conversationUsers as $conv)
                <a href="{{ route('messages.conversation', $conv['user']) }}" class="text-decoration-none">
                    <div class="d-flex align-items-center gap-3 px-3 py-3 border-bottom contact-item {{ $conv['unread_count'] > 0 ? 'bg-primary-subtle bg-opacity-10' : '' }}" data-user="{{ $conv['user']->id }}">
                        <div class="table-avatar" style="background:linear-gradient(135deg,var(--primary),var(--primary-light));width:42px;height:42px;font-size:0.85rem;">
                            {{ strtoupper(substr($conv['user']->name, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1" style="min-width:0;">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold" style="font-size:0.85rem;color:var(--gray-700);">{{ $conv['user']->name }}</span>
                                <small style="color:var(--gray-400);font-size:0.65rem;">{{ $conv['last_message']->created_at->diffForHumans() }}</small>
                            </div>
                            <div style="font-size:0.75rem;color:var(--gray-500);" class="text-truncate">
                                {{ $conv['last_message']->body }}
                            </div>
                        </div>
                        @if($conv['unread_count'] > 0)
                        <span class="badge-premium badge-confirmed" style="font-size:0.6rem;min-width:20px;height:20px;display:flex;align-items:center;justify-content:center;">{{ $conv['unread_count'] }}</span>
                        @endif
                    </div>
                </a>
                @empty
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                    <h6>No conversations yet</h6>
                    <p>Start a new conversation with a staff member.</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="card-custom mt-3">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-user-plus me-2"></i> New Conversation</span>
            </div>
            <div class="card-body-custom">
                <select class="form-select form-premium" id="new-conversation-user">
                    <option value="">Select a person...</option>
                    @foreach($availableUsers as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ ucfirst($user->roles->first()?->name) }})</option>
                    @endforeach
                </select>
                <button class="btn btn-premium btn-sm-premium mt-2 w-100" onclick="startConversation()">
                    <i class="fas fa-comment me-1"></i> Start Chat
                </button>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-envelope me-2"></i> Select a Conversation</span>
            </div>
            <div class="card-body-custom d-flex align-items-center justify-content-center" style="min-height:400px;">
                <div class="text-center">
                    <div style="font-size:3rem;color:var(--gray-200);margin-bottom:1rem;">
                        <i class="fas fa-comment-dots"></i>
                    </div>
                    <h5 style="color:var(--gray-500);">Select a conversation to start chatting</h5>
                    <p style="color:var(--gray-400);font-size:0.85rem;">Choose a person from the list or start a new conversation.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function startConversation() {
    const userId = $('#new-conversation-user').val();
    if (!userId) {
        showToast('Please select a person.', 'warning');
        return;
    }
    window.location.href = '{{ url('/messages') }}/' + userId;
}

function loadUnreadCount() {
    $.get('{{ route('messages.unread-count') }}', function(data) {
        $('#total-unread').text(data.count);
        if (data.count > 0) {
            $('#total-unread').show();
        } else {
            $('#total-unread').hide();
        }
    });
}

setInterval(loadUnreadCount, 15000);
</script>
@endpush
