<div
    class="gx-chat"
    wire:poll.5s="refreshSelectedConversation"
    data-total-unread="{{ $totalUnreadMessages }}"
>

    <style>
        .gx-chat {
            --chat-border: var(--bs-border-color, #dee2e6);
            --chat-bg: var(--bs-body-bg, #fff);
            --chat-muted: var(--bs-secondary-color, #6c757d);
        }
        .gx-chat .chat-shell {
            display: grid;
            grid-template-columns: 340px minmax(0, 1fr);
            height: 70vh;
            min-height: 520px;
            background: var(--chat-bg);
            border: 1px solid var(--chat-border);
            border-radius: 15px;
            overflow: hidden;
        }
        .gx-chat .chat-sidebar {
            border-right: 1px solid var(--chat-border);
            display: flex;
            flex-direction: column;
            min-height: 0;
        }
        .gx-chat .chat-sidebar-header {
            padding: 18px;
            border-bottom: 1px solid var(--chat-border);
        }
        .gx-chat .chat-list { overflow-y: auto; flex: 1; }
        .gx-chat .chat-client {
            display: block;
            width: 100%;
            text-align: left;
            padding: 15px;
            border: 0;
            border-bottom: 1px solid var(--chat-border);
            background: transparent;
            color: inherit;
            cursor: pointer;
        }
        .gx-chat .chat-client:hover { background: var(--bs-tertiary-bg, #f5f6f8); }
        .gx-chat .chat-client.active { background: var(--bs-primary-bg-subtle, #e7f1ff); }
        .gx-chat .chat-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #1764b5;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: 700;
        }
        .gx-chat .chat-window {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 0;
        }
        .gx-chat .chat-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--chat-border);
        }
        .gx-chat .chat-messages {
            flex: 1 1 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 16px;
            background: var(--bs-tertiary-bg, #f8f9fa);
        }
        .gx-chat .chat-row {
            display: flex;
            flex: 0 0 auto;
            width: 100%;
            min-width: 0;
            margin: 0;
        }
        .gx-chat .chat-row.admin { justify-content: flex-end; }
        .gx-chat .chat-row.client { justify-content: flex-start; }
        .gx-chat .chat-bubble {
            box-sizing: border-box;
            width: fit-content;
            max-width: min(78%, 600px);
            min-width: 0;
            padding: 10px 14px;
            border-radius: 12px;
            overflow-wrap: anywhere;
            white-space: normal;
        }
        .gx-chat .chat-row.admin .chat-bubble {
            background: #1764b5;
            color: #fff;
            border-bottom-right-radius: 4px;
        }
        .gx-chat .chat-row.client .chat-bubble {
            background: var(--chat-bg);
            color: var(--bs-body-color, #212529);
            border: 1px solid var(--chat-border);
            border-bottom-left-radius: 4px;
        }
        .gx-chat .chat-message-text { white-space: pre-wrap; }
        .gx-chat .chat-time {
            font-size: 11px;
            line-height: 1.4;
            opacity: .75;
            margin-top: 8px;
            text-align: right;
        }
        /* Attachment messages have a predictable width without stretching text messages. */
        .gx-chat .chat-bubble:has(.chat-attachments) {
            width: min(100%, 440px);
            max-width: min(90%, 440px);
        }
        .gx-chat .chat-attachments {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 8px;
            min-width: 0;
        }
        .gx-chat .chat-attachment-item {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border-radius: 9px;
            background: rgba(128, 128, 128, .13);
        }
        .gx-chat .chat-attachment-info {
            display: flex;
            align-items: center;
            gap: 9px;
            flex: 1 1 auto;
            min-width: 0;
            text-align: left;
        }
        .gx-chat .chat-attachment-info > i {
            flex: 0 0 auto;
            font-size: 19px;
        }
        .gx-chat .chat-attachment-details {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            flex: 1 1 auto;
            min-width: 0;
            text-align: left;
        }
        .gx-chat .chat-attachment-details strong {
            display: block;
            width: 100%;
            min-width: 0;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.45;
            text-align: left;
            overflow-wrap: anywhere;
            word-break: normal;
            white-space: normal;
        }
        .gx-chat .chat-attachment-details small {
            display: block;
            font-size: 11px;
            opacity: .8;
            text-align: left;
        }
        .gx-chat .chat-attachment-download {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: auto;
            padding: 7px 10px;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }
        .gx-chat .chat-attachment-download:hover {
            background: #1d4ed8;
            color: #fff;
        }
        .gx-chat .chat-compose {
            padding: 15px;
            border-top: 1px solid var(--chat-border);
            background: var(--chat-bg);
        }
        .gx-chat .chat-empty {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--chat-muted);
            text-align: center;
            padding: 30px;
        }
        @media (max-width: 767px) {
            .gx-chat .chat-shell { grid-template-columns: 1fr; height: auto; }
            .gx-chat .chat-sidebar {
                height: 260px;
                border-right: 0;
                border-bottom: 1px solid var(--chat-border);
            }
            .gx-chat .chat-window { height: 500px; }
            .gx-chat .chat-bubble { max-width: 90%; }
            .gx-chat .chat-bubble:has(.chat-attachments) { max-width: 96%; }
        }
        @media (max-width: 420px) {
            .gx-chat .chat-attachment-item { flex-wrap: wrap; }
            .gx-chat .chat-attachment-download { margin-left: auto; }
        }

 


        /* ==========================================
        Step 31.6.7.4.3 - Admin Attachment Preview
        ========================================== */

        .gx-chat .chat-attachment-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 7px;
            flex: 0 0 auto;
        }

        .gx-chat .chat-attachment-preview {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border: none;
            border-radius: 6px;
            padding: 7px 10px;
            background: #e0f2fe;
            color: #075985;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .gx-chat .chat-attachment-preview:hover {
            background: #bae6fd;
        }

        .gx-chat .chat-attachment-actions .chat-attachment-download {
            margin-left: 0;
        }

        /* Preview overlay */

        .gx-admin-preview-overlay {
            position: fixed;
            inset: 0;
            z-index: 20000;
            background: rgba(15, 23, 42, .78);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        /* Ensure hidden overlay stays hidden */

        .gx-admin-preview-overlay[hidden] {
            display: none !important;
        }

        .gx-admin-preview-modal {
            width: min(950px, 100%);
            height: min(85dvh, 850px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .35);
        }

        .gx-admin-preview-header {
            padding: 13px 16px;
            background: #003366;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .gx-admin-preview-header strong {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 14px;
        }

        .gx-admin-preview-header button {
            border: none;
            background: transparent;
            color: #fff;
            cursor: pointer;
            font-size: 18px;
            flex-shrink: 0;
        }

        .gx-admin-preview-content {
            flex: 1;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: auto;
            background: #f1f5f9;
        }

        .gx-admin-preview-content img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .gx-admin-preview-content iframe {
            width: 100%;
            height: 100%;
            border: none;
            background: #fff;
        }

        @media (max-width: 767px) {
            .gx-chat .chat-attachment-item {
                flex-wrap: wrap;
            }

            .gx-chat .chat-attachment-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .gx-admin-preview-overlay {
                padding: 10px;
            }

            .gx-admin-preview-modal {
                height: 90dvh;
            }
        }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-chat-dots-fill text-primary me-2"></i>
                Support Chat Inbox
            </h4>
            <div class="text-body-secondary small">
                Manage client conversations and support requests
            </div>
        </div>

        <span class="badge text-bg-success">
            <i class="bi bi-arrow-repeat me-1"></i>
            Auto Refresh: 5s
        </span>
    </div>

    <div class="chat-shell">

        {{-- LEFT: CONVERSATIONS --}}
        <div class="chat-sidebar">

            <div class="chat-sidebar-header">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Conversations</h6>
                    <span class="badge text-bg-primary">
                        {{ $conversations->count() }}
                    </span>
                </div>

                <input
                    type="search"
                    class="form-control"
                    placeholder="Search client name or ID..."
                    wire:model.live.debounce.400ms="search"
                >
            </div>

            <div class="chat-list">

                @forelse($conversations as $conversation)

                    <button
                        type="button"
                        wire:key="conversation-{{ $conversation->id }}"
                        wire:click="selectConversation({{ $conversation->id }})"
                        class="chat-client {{ $selectedConversationId === (int) $conversation->id ? 'active' : '' }}"
                    >
                        <div class="d-flex gap-3 align-items-center">

                            <div class="chat-avatar">
                                {{ strtoupper(substr($conversation->client?->name ?? 'C', 0, 1)) }}
                            </div>

                            <div class="flex-grow-1" style="min-width:0">

                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <strong class="text-truncate">
                                        {{ $conversation->client?->name ?? 'Unknown Client' }}
                                    </strong>

                                    @if($conversation->unread_count > 0)
                                        <span class="badge rounded-pill text-bg-danger">
                                            {{ $conversation->unread_count }}
                                        </span>
                                    @endif
                                </div>

                                <div class="small text-body-secondary">
                                    Client ID: {{ $conversation->client_id }}
                                </div>

                                <div class="small text-body-secondary">
                                    {{ $conversation->last_message_at
                                        ? $conversation->last_message_at->diffForHumans()
                                        : 'No messages yet' }}
                                </div>

                            </div>
                        </div>
                    </button>

                @empty

                    <div class="p-4 text-center text-body-secondary">
                        <i class="bi bi-chat-square-text fs-2"></i>
                        <p class="mt-2 mb-0">No conversations found.</p>
                    </div>

                @endforelse

            </div>
        </div>

        {{-- RIGHT: CHAT WINDOW --}}
        <div class="chat-window">

            @if($selectedConversation)

                <div class="chat-header">
                    <div class="d-flex align-items-center justify-content-between gap-2">

                        <div>
                            <div class="fw-bold">
                                {{ $selectedConversation->client?->name ?? 'Unknown Client' }}
                            </div>

                            <div class="small text-body-secondary">
                                Client ID: {{ $selectedConversation->client_id }}
                                &nbsp;|&nbsp;
                                Conversation #{{ $selectedConversation->id }}
                            </div>
                        </div>

                        <span class="badge text-bg-success">
                            {{ ucfirst($selectedConversation->status) }}
                        </span>

                    </div>
                </div>

                <div
                    class="chat-messages"
                    id="admin-chat-messages"
                    data-conversation-id="{{ $selectedConversation->id }}"
                    data-last-message-id="{{ $messages->last()?->id ?? 0 }}"
                >

                    @if($hasOlderMessages)
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary"
                            wire:click="loadOlderMessages"
                            onclick="window.globexaChatSaveScroll?.()"
                            wire:loading.attr="disabled"
                            wire:target="loadOlderMessages"
                        >
                            <span wire:loading.remove wire:target="loadOlderMessages">
                                Load Older Messages
                            </span>

                            <span wire:loading wire:target="loadOlderMessages">
                                Loading...
                            </span>
                        </button>
                    @endif

                    @forelse($messages as $message)

                        <div
                            wire:key="chat-message-{{ $message->id }}"
                            class="chat-row {{ $message->sender_type === 'admin' ? 'admin' : 'client' }}"
                        >
                            <div class="chat-bubble">

                                {{-- Message sender --}}
                                <div class="small fw-bold mb-1">
                                    {{ $message->sender_type === 'admin' ? 'Support' : 'Client' }}
                                </div>

                                {{-- Normal text message --}}
                                @if(
                                    $message->message &&
                                    (
                                        $message->message !== 'Attachment' ||
                                        $message->attachments->isEmpty()
                                    )
                                )
                                    <div class="chat-message-text">
                                        {{ $message->message }}
                                    </div>
                                @endif

                                {{-- Step 31.6: Chat attachments --}}
                                @if($message->attachments->isNotEmpty())

                                    <div class="chat-attachments">

                                        @foreach($message->attachments as $attachment)

                                            @php
                                                $fileSize = (int) $attachment->file_size;

                                                if ($fileSize >= 1048576) {
                                                    $formattedSize = number_format(
                                                        $fileSize / 1048576,
                                                        2
                                                    ) . ' MB';
                                                } elseif ($fileSize >= 1024) {
                                                    $formattedSize = number_format(
                                                        $fileSize / 1024,
                                                        1
                                                    ) . ' KB';
                                                } else {
                                                    $formattedSize = $fileSize . ' B';
                                                }
                                            @endphp

                                            <div
                                                class="chat-attachment-item"
                                                wire:key="chat-attachment-{{ $attachment->id }}"
                                            >

                                                <div class="chat-attachment-info">

                                                    <i class="bi bi-paperclip"></i>

                                                    <div class="chat-attachment-details">

                                                        <strong>
                                                            {{ $attachment->original_name }}
                                                        </strong>

                                                        <small>
                                                            {{ $formattedSize }}
                                                        </small>

                                                    </div>

                                                </div>

                                                {{-- Step 31.6.7.4.3: Admin attachment preview and download --}}

                                                @php
                                                    $extension = strtolower(
                                                        pathinfo($attachment->original_name, PATHINFO_EXTENSION)
                                                    );

                                                    $canPreview = in_array(
                                                        $extension,
                                                        ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
                                                        true
                                                    );
                                                @endphp

                                                <div class="chat-attachment-actions">

                                                    @if($canPreview)
                                                        <button
                                                            type="button"
                                                            class="chat-attachment-preview"
                                                            data-preview-url="{{ route('admin.chat.attachments.preview', ['attachmentId' => $attachment->id]) }}"
                                                            data-preview-name="{{ $attachment->original_name }}"
                                                            data-preview-type="{{ $extension === 'pdf' ? 'pdf' : 'image' }}"
                                                            onclick="window.globexaAdminChatPreview(this)"
                                                            title="Preview {{ $attachment->original_name }}"
                                                        >
                                                            <i class="bi bi-eye"></i>
                                                            Preview
                                                        </button>
                                                    @endif

                                                    <a
                                                        href="{{ route('admin.chat.attachments.download', ['attachmentId' => $attachment->id]) }}"
                                                        class="chat-attachment-download"
                                                        title="Download {{ $attachment->original_name }}"
                                                        download
                                                    >
                                                        <i class="bi bi-download"></i>
                                                        Download
                                                    </a>

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                @endif

                                {{-- Existing timestamp and read status --}}
                                <div class="chat-time">

                                    {{ $message->created_at?->format('d M Y, h:i A') }}

                                    @if($message->sender_type === 'admin')
                                        &nbsp;·&nbsp;
                                        {{ $message->read_at ? 'Read' : 'Sent' }}
                                    @endif

                                </div>

                            </div>
                        </div>

                    @empty

                        <div class="text-center text-body-secondary mt-5">
                            No messages in this conversation.
                        </div>

                    @endforelse

                </div>

                <div class="chat-compose">

                    {{-- Client Typing Indicator --}}
                    <div
                        class="small text-primary mb-2"
                        wire:poll.2s="refreshClientTyping"
                    >
                        @if($clientIsTyping)
                            <span>
                                <i class="bi bi-three-dots"></i>
                                Client is typing...
                            </span>
                        @endif
                    </div>

    {{-- ==========================================
        Admin Attachment Upload
    ========================================== --}}

    <form
        wire:submit.prevent="uploadAttachment"
        enctype="multipart/form-data"
        class="mb-2"
    >
        <div class="d-flex align-items-center gap-2">

            <input
                type="file"
                id="adminChatAttachment"
                class="form-control form-control-sm"
                wire:model="attachmentFile"
                accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx"
            >

            <button
                type="submit"
                class="btn btn-sm btn-outline-primary"
                wire:loading.attr="disabled"
                wire:target="attachmentFile,uploadAttachment"
                @disabled(!$selectedConversationId)
            >
                <span
                    wire:loading.remove
                    wire:target="attachmentFile,uploadAttachment"
                >
                    <i class="bi bi-paperclip"></i>
                    Upload
                </span>

                <span
                    wire:loading
                    wire:target="attachmentFile,uploadAttachment"
                >
                    <span class="spinner-border spinner-border-sm"></span>
                    Uploading...
                </span>
            </button>

        </div>

        <div class="small text-body-secondary mt-1">
            PDF, Image, Word, Excel — Maximum 10 MB
        </div>

    @error('attachmentFile')
        <div class="text-danger small mt-1">
            {{ $message }}
        </div>
    @enderror

    {{-- Step 31.6.7.5: Upload Success Notification --}}
    @if($attachmentSuccessMessage)
        <div
            class="alert alert-success alert-dismissible fade show mt-2 mb-0 py-2 px-3"
            role="status"
            wire:key="admin-attachment-success"
        >
            <i class="bi bi-check-circle-fill me-1"></i>

            {{ $attachmentSuccessMessage }}

            <button
                type="button"
                class="btn-close"
                aria-label="Close"
                wire:click="$set('attachmentSuccessMessage', '')"
            ></button>
        </div>
    @endif

    </form>

{{-- ==========================================
     Admin Text Message
========================================== --}}

<form wire:submit="sendMessage">

    <div class="input-group">

        <input
            type="text"
            class="form-control"
            placeholder="Type your reply..."
            wire:model="newMessage"
            wire:keydown.throttle.2000ms="$wire.updateAdminTyping(true)"
            wire:blur="$wire.updateAdminTyping(false)"
            maxlength="5000"
            autocomplete="off"
        >

        <button
            type="submit"
            class="btn btn-primary"
            wire:loading.attr="disabled"
            wire:target="sendMessage"
        >
            <i class="bi bi-send-fill"></i>
            Send
        </button>

    </div>

    @error('newMessage')
        <div class="text-danger small mt-2">
            {{ $message }}
        </div>
    @enderror

</form>

                </div>

            @else

                <div class="chat-empty">
                    <i class="bi bi-chat-square-dots display-3 mb-3"></i>

                    <h5>Select a Conversation</h5>

                    <p>
                        Choose a client from the left panel
                        to view messages and send replies.
                    </p>
                </div>

            @endif

        </div>
    </div>

    {{-- Step 31.6.7.4.3: Admin Image/PDF Preview Modal --}}

    <div
        id="gx-admin-chat-preview-overlay"
        class="gx-admin-preview-overlay"
        wire:ignore
        hidden
    >
        <div
            class="gx-admin-preview-modal"
            role="dialog"
            aria-modal="true"
            aria-label="Attachment Preview"
        >
            <div class="gx-admin-preview-header">

                <strong id="gx-admin-preview-filename">
                    Attachment Preview
                </strong>

                <button
                    type="button"
                    id="gx-admin-preview-close"
                    aria-label="Close Preview"
                >
                    <i class="bi bi-x-lg"></i>
                </button>

            </div>

            <div
                id="gx-admin-preview-content"
                class="gx-admin-preview-content"
            ></div>

        </div>
    </div>

</div>



@script
<script>
    (() => {
        let currentConversationId = null;
        let lastMessageId = null;
        let nearBottom = true;
        let observedContainer = null;
        let scheduled = false;
        let olderScrollPosition = null;

        window.globexaChatSaveScroll = () => {
            const container = getContainer();

            if (!container) return;

            olderScrollPosition = {
                conversationId: container.dataset.conversationId,
                scrollHeight: container.scrollHeight,
                scrollTop: container.scrollTop,
            };
        };

        const getContainer = () =>
            $wire.$el.querySelector('#admin-chat-messages');

        const scrollBottom = (container) => {
            if (!container) return;

            container.scrollTop = container.scrollHeight;
            nearBottom = true;
        };

        const bindContainer = (container) => {
            if (observedContainer === container) return;

            if (observedContainer) {
                observedContainer.removeEventListener(
                    'scroll',
                    handleScroll
                );
            }

            observedContainer = container;

            if (container) {
                container.addEventListener(
                    'scroll',
                    handleScroll,
                    { passive: true }
                );
            }
        };

        const handleScroll = () => {
            const container = getContainer();

            if (!container) return;

            const distance =
                container.scrollHeight -
                container.scrollTop -
                container.clientHeight;

            nearBottom = distance < 150;
        };

        const checkMessages = () => {
            scheduled = false;

            const container = getContainer();

            if (!container) {
                bindContainer(null);
                currentConversationId = null;
                lastMessageId = null;
                nearBottom = true;
                olderScrollPosition = null;
                return;
            }

            bindContainer(container);

            const conversationId =
                container.dataset.conversationId;

            const messageId =
                container.dataset.lastMessageId;

            if (
                olderScrollPosition &&
                olderScrollPosition.conversationId === conversationId
            ) {
                const heightDifference =
                    container.scrollHeight -
                    olderScrollPosition.scrollHeight;

                if (heightDifference > 0) {
                    container.scrollTop =
                        olderScrollPosition.scrollTop + heightDifference;
                }

                olderScrollPosition = null;

                currentConversationId = conversationId;
                lastMessageId = messageId;

                return;
            }


            const conversationChanged =
                currentConversationId !== conversationId;

            const messageChanged =
                lastMessageId !== messageId;

            if (conversationChanged) {
                olderScrollPosition = null;
                currentConversationId = conversationId;
                lastMessageId = messageId;

                scrollBottom(container);
                return;
            }

            if (messageChanged) {
                lastMessageId = messageId;

                if (nearBottom) {
                    scrollBottom(container);
                }
            }
        };

        const scheduleCheck = () => {
            if (scheduled) return;

            scheduled = true;

            requestAnimationFrame(() => {
                requestAnimationFrame(checkMessages);
            });
        };

        // Detect messages added by Livewire polling.
        const observer = new MutationObserver(scheduleCheck);

        observer.observe($wire.$el, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: [
                'data-conversation-id',
                'data-last-message-id'
            ]
        });

        // Conversation selected or admin reply sent.
        $wire.on('admin-chat-scroll-bottom', () => {
            scheduleCheck();

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    scrollBottom(getContainer());
                });
            });
        });


        // Load Older Messages
        $wire.on('admin-chat-older-loaded', () => {
            scheduleCheck();
        });

        // Initial page load.
        scheduleCheck();
    })();
</script>
@endscript




@script
<script>
    (() => {
        const overlay = document.getElementById(
            'gx-admin-chat-preview-overlay'
        );

        const content = document.getElementById(
            'gx-admin-preview-content'
        );

        const filename = document.getElementById(
            'gx-admin-preview-filename'
        );

        const closeButton = document.getElementById(
            'gx-admin-preview-close'
        );

        if (!overlay || !content || !filename || !closeButton) {
            return;
        }

        let previousFocus = null;

        const closePreview = () => {
            overlay.hidden = true;
            content.replaceChildren();
            document.body.style.overflow = '';

            if (previousFocus?.isConnected) {
                previousFocus.focus();
            }
        };

        window.globexaAdminChatPreview = (button) => {
            const url = button.dataset.previewUrl;
            const name = button.dataset.previewName;
            const type = button.dataset.previewType;

            if (!url || !['image', 'pdf'].includes(type)) {
                return;
            }

            previousFocus = document.activeElement;

            filename.textContent = name || 'Attachment Preview';

            content.replaceChildren();

            if (type === 'image') {
                const img = document.createElement('img');

                img.src = url;
                img.alt = name || 'Attachment';

                content.appendChild(img);
            }

            if (type === 'pdf') {
                const iframe = document.createElement('iframe');

                iframe.src = url;
                iframe.title = name || 'PDF Preview';

                content.appendChild(iframe);
            }

            overlay.hidden = false;
            document.body.style.overflow = 'hidden';
            closeButton.focus();
        };

        closeButton.addEventListener('click', closePreview);

        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) {
                closePreview();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !overlay.hidden) {
                closePreview();
            }
        });
    })();
</script>

@endscript

@script
<script>
    (() => {
        const baseTitle = 'Globexa Capital Ltd';

        const updateChatBrowserTitle = () => {
            const element = document.querySelector(
                '.gx-chat[data-total-unread]'
            );

            if (!element) {
                document.title = baseTitle;
                return;
            }

            const unreadCount = Math.max(
                0,
                Number(element.dataset.totalUnread || 0)
            );

            document.title = unreadCount > 0
                ? `(${unreadCount > 99 ? '99+' : unreadCount}) ${baseTitle}`
                : baseTitle;
        };

        updateChatBrowserTitle();

        const observer = new MutationObserver(
            updateChatBrowserTitle
        );

        observer.observe(document.body, {
            attributes: true,
            subtree: true,
            attributeFilter: ['data-total-unread']
        });

        document.addEventListener(
            'livewire:navigating',
            () => {
                observer.disconnect();
                document.title = baseTitle;
            },
            { once: true }
        );
    })();
</script>
@endscript