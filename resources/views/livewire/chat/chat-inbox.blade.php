<div class="gx-chat" wire:poll.5s="refreshSelectedConversation">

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

        .gx-chat .chat-list {
            overflow-y: auto;
            flex: 1;
        }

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

        .gx-chat .chat-client:hover {
            background: var(--bs-tertiary-bg, #f5f6f8);
        }

        .gx-chat .chat-client.active {
            background: var(--bs-primary-bg-subtle, #e7f1ff);
        }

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
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: var(--bs-tertiary-bg, #f8f9fa);
        }

        .gx-chat .chat-row {
            display: flex;
            margin-bottom: 15px;
        }

        .gx-chat .chat-row.admin {
            justify-content: flex-end;
        }

        .gx-chat .chat-row.client {
            justify-content: flex-start;
        }

        .gx-chat .chat-bubble {
            max-width: 78%;
            padding: 11px 15px;
            border-radius: 14px;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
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

        .gx-chat .chat-time {
            font-size: 11px;
            opacity: .75;
            margin-top: 5px;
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
            .gx-chat .chat-shell {
                grid-template-columns: 1fr;
                height: auto;
            }

            .gx-chat .chat-sidebar {
                height: 260px;
                border-right: 0;
                border-bottom: 1px solid var(--chat-border);
            }

            .gx-chat .chat-window {
                height: 500px;
            }
        }

        /* ==========================================
        Globexa Admin Chat - Grid Layout Fix
        ========================================== */

        .gx-chat .chat-messages {
            flex: 1 1 0 !important;
            min-height: 0 !important;

            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;

            overflow-y: auto !important;
            overflow-x: hidden !important;

            padding: 16px !important;
            gap: 12px !important;
        }

        /* Each message row must occupy only its content height */

        .gx-chat .chat-messages > .chat-row {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) !important;

            flex: 0 0 auto !important;

            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;

            margin: 0 !important;
            padding: 0 !important;

            align-items: start !important;
        }

        /* Client messages: left */

        .gx-chat .chat-messages > .chat-row.client {
            justify-items: start !important;
        }

        /* Admin messages: right */

        .gx-chat .chat-messages > .chat-row.admin {
            justify-items: end !important;
        }

        /* Bubble size follows content */

        .gx-chat .chat-messages > .chat-row > .chat-bubble {
            display: block !important;

            width: fit-content !important;
            max-width: min(75%, 600px) !important;

            height: auto !important;
            min-height: 0 !important;

            margin: 0 !important;
            padding: 10px 14px !important;

            box-sizing: border-box !important;

            overflow-wrap: anywhere !important;
            white-space: normal !important;

            border-radius: 12px !important;
        }

        /* Bubble internal elements */

        .gx-chat .chat-messages .chat-bubble > div {
            display: block !important;

            width: auto !important;
            height: auto !important;
            min-height: 0 !important;

            padding: 0 !important;
        }

        /* Preserve multiline message text */

        .gx-chat .chat-messages .chat-bubble > div:nth-child(2) {
            white-space: pre-wrap !important;
        }

        /* Client bubble */

        .gx-chat .chat-messages > .chat-row.client > .chat-bubble {
            background: var(--bs-body-bg, #fff) !important;
            color: var(--bs-body-color, #212529) !important;

            border: 1px solid var(--bs-border-color, #dee2e6) !important;
            border-bottom-left-radius: 4px !important;
        }

        /* Admin bubble */

        .gx-chat .chat-messages > .chat-row.admin > .chat-bubble {
            background: #1764b5 !important;
            color: #fff !important;

            border: none !important;
            border-bottom-right-radius: 4px !important;
        }

        /* Timestamp */

        .gx-chat .chat-messages .chat-time {
            margin-top: 6px !important;
            font-size: 11px !important;
            line-height: 1.4 !important;
            text-align: right !important;
            opacity: 0.75 !important;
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

                                <div class="small fw-bold mb-1">
                                    {{ $message->sender_type === 'admin' ? 'Support' : 'Client' }}
                                </div>

                                <div>{{ $message->message }}</div>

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

                    <form wire:submit="sendMessage">

                        <div class="input-group">

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Type your reply..."
                                wire:model="newMessage"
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