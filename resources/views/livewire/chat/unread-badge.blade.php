<span
    wire:poll.5s
    id="globexa-chat-notification"
    data-latest-message-id="{{ $latestClientMessageId }}"
    data-client-name="{{ $latestClientName }}"
    data-message-preview="{{ $latestMessagePreview }}"
    data-conversation-id="{{ $latestConversationId }}"
>
    @if($unreadCount > 0)
        <span class="badge text-bg-danger ms-2">
            {{ $unreadCount }}
        </span>
    @endif
</span>