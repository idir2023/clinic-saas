@extends('layouts.app')
@section('title', 'Conversation with ' . $otherUser->name)
@section('page-title', 'Messages')
@section('page-subtitle', 'Conversation with ' . $otherUser->name)
@section('content')

<div class="row g-4">
    <div class="col-md-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <span class="card-title"><i class="fas fa-arrow-left me-2"></i> <a href="{{ route('messages.index') }}" class="text-decoration-none" style="color:inherit;">Back</a></span>
            </div>
            <div class="card-body-custom p-0">
                @foreach($conversationUsers ?? [] as $conv)
                <a href="{{ route('messages.conversation', $conv['user']) }}" class="text-decoration-none">
                    <div class="d-flex align-items-center gap-3 px-3 py-3 border-bottom contact-item {{ $conv['user']->id === $otherUser->id ? 'bg-primary-subtle bg-opacity-20' : '' }} {{ $conv['unread_count'] > 0 ? 'bg-primary-subtle bg-opacity-10' : '' }}">
                        <div class="table-avatar" style="background:linear-gradient(135deg,var(--primary),var(--primary-light));width:42px;height:42px;font-size:0.85rem;">
                            {{ strtoupper(substr($conv['user']->name, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1" style="min-width:0;">
                            <div class="fw-semibold" style="font-size:0.85rem;color:var(--gray-700);">{{ $conv['user']->name }}</div>
                            <div style="font-size:0.72rem;color:var(--gray-400);">{{ $conv['last_message']->created_at->diffForHumans() }}</div>
                        </div>
                        @if($conv['unread_count'] > 0)
                        <span class="badge-premium badge-confirmed" style="font-size:0.6rem;">{{ $conv['unread_count'] }}</span>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header-custom d-flex align-items-center gap-3">
                <div class="table-avatar" style="background:linear-gradient(135deg,var(--primary),var(--primary-light));width:38px;height:38px;font-size:0.75rem;">
                    {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                </div>
                <div>
                    <div class="fw-semibold" style="font-size:0.88rem;">{{ $otherUser->name }}</div>
                    <div style="font-size:0.72rem;color:var(--gray-400);">{{ $otherUser->roles->first()?->name ?? 'User' }}</div>
                </div>
            </div>
            <div class="card-body-custom p-0" id="message-container" style="height:450px;overflow-y:auto;background:var(--gray-50);">
                <div class="p-3 d-flex flex-column gap-2" id="messages-list">
                    @foreach($messages as $msg)
                    <div class="d-flex {{ $msg->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }} message-item">
                        <div class="{{ $msg->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-white border' }}" style="max-width:75%;padding:0.6rem 1rem;border-radius:{{ $msg->sender_id === auth()->id() ? '18px 18px 4px 18px' : '18px 18px 18px 4px' }};font-size:0.85rem;line-height:1.4;box-shadow:0 1px 2px rgba(0,0,0,0.05);">
                            <div>{{ $msg->body }}</div>
                            @if($msg->attachment)
                            <div class="mt-1">
                                <a href="{{ Storage::url($msg->attachment) }}" target="_blank" class="text-decoration-none small {{ $msg->sender_id === auth()->id() ? 'text-white text-opacity-75' : 'text-primary' }}">
                                    <i class="fas fa-paperclip me-1"></i> {{ $msg->attachment_name ?? 'Attachment' }}
                                </a>
                            </div>
                            @endif
                            <div style="font-size:0.6rem;margin-top:0.2rem;{{ $msg->sender_id === auth()->id() ? 'color:rgba(255,255,255,0.6)' : 'color:var(--gray-400)' }};">
                                {{ $msg->created_at->diffForHumans() }}
                                @if($msg->sender_id === auth()->id() && $msg->read_at)
                                <i class="fas fa-check-double ms-1" style="font-size:0.5rem;"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="card-footer-custom" style="border-radius:0 0 1rem 1rem;">
                <form id="message-form" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
                    <div class="d-flex gap-2">
                        <div style="flex-shrink:0;">
                            <label for="attachment-input" class="btn btn-ghost-premium btn-sm-premium mb-0" style="cursor:pointer;padding:0.5rem 0.75rem;">
                                <i class="fas fa-paperclip"></i>
                            </label>
                            <input type="file" id="attachment-input" name="attachment" style="display:none;" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.txt">
                        </div>
                        <textarea class="form-control form-premium" name="body" id="message-body" rows="1" placeholder="Type your message..." style="resize:none;border-radius:12px;"></textarea>
                        <button type="submit" class="btn btn-premium" style="border-radius:12px;padding:0.5rem 1.2rem;">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    scrollToBottom();

    $('#message-form').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const body = $('#message-body').val().trim();
        const file = $('#attachment-input')[0].files[0];

        if (!body && !file) {
            showToast('Please type a message or attach a file.', 'warning');
            return;
        }

        $.ajax({
            url: '{{ route('messages.send') }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                appendMessage(response.message);
                $('#message-body').val('');
                $('#attachment-input').val('');
            },
            error: function() {
                showToast('Failed to send message.', 'error');
            }
        });
    });

    setInterval(loadMessages, 5000);
});

function appendMessage(msg) {
    const isMine = msg.is_mine;
    const html = `
        <div class="d-flex ${isMine ? 'justify-content-end' : 'justify-content-start'} message-item">
            <div class="${isMine ? 'bg-primary text-white' : 'bg-white border'}" style="max-width:75%;padding:0.6rem 1rem;border-radius:${isMine ? '18px 18px 4px 18px' : '18px 18px 18px 4px'};font-size:0.85rem;line-height:1.4;box-shadow:0 1px 2px rgba(0,0,0,0.05);">
                <div>${msg.body || ''}</div>
                ${msg.attachment ? `<div class="mt-1"><a href="${msg.attachment}" target="_blank" class="text-decoration-none small ${isMine ? 'text-white text-opacity-75' : 'text-primary'}"><i class="fas fa-paperclip me-1"></i> ${msg.attachment_name || 'Attachment'}</a></div>` : ''}
                <div style="font-size:0.6rem;margin-top:0.2rem;${isMine ? 'color:rgba(255,255,255,0.6)' : 'color:var(--gray-400)'};">${msg.created_at}</div>
            </div>
        </div>
    `;
    $('#messages-list').append(html);
    scrollToBottom();
}

function loadMessages() {
    $.get('{{ route('messages.conversation-data', $otherUser) }}', function(data) {
        $('#messages-list').empty();
        data.messages.forEach(function(msg) {
            const isMine = msg.is_mine;
            const html = `
                <div class="d-flex ${isMine ? 'justify-content-end' : 'justify-content-start'} message-item">
                    <div class="${isMine ? 'bg-primary text-white' : 'bg-white border'}" style="max-width:75%;padding:0.6rem 1rem;border-radius:${isMine ? '18px 18px 4px 18px' : '18px 18px 18px 4px'};font-size:0.85rem;line-height:1.4;box-shadow:0 1px 2px rgba(0,0,0,0.05);">
                        <div>${msg.body || ''}</div>
                        ${msg.attachment ? `<div class="mt-1"><a href="${msg.attachment}" target="_blank" class="text-decoration-none small ${isMine ? 'text-white text-opacity-75' : 'text-primary'}"><i class="fas fa-paperclip me-1"></i> ${msg.attachment_name || 'Attachment'}</a></div>` : ''}
                        <div style="font-size:0.6rem;margin-top:0.2rem;${isMine ? 'color:rgba(255,255,255,0.6)' : 'color:var(--gray-400)'};">${msg.created_at}</div>
                    </div>
                </div>
            `;
            $('#messages-list').append(html);
        });
        scrollToBottom();
    });
}

function scrollToBottom() {
    const container = document.getElementById('message-container');
    if (container) container.scrollTop = container.scrollHeight;
}
</script>
@endpush
