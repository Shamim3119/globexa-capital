<?php

namespace App\Livewire\Chat;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ChatInbox extends Component
{
    public ?int $selectedConversationId = null;

    public string $search = '';

    public string $newMessage = '';

    public int $messageLimit = 50;

    public function mount(): void
    {
        $this->authorizeAdmin();

        // Get conversation ID from desktop notification URL.
        // Example: /chat?conversation=35

        $conversationId = request()->query('conversation');

        if (
            is_scalar($conversationId) &&
            filter_var(
                $conversationId,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            ) !== false
        ) {
            $conversationId = (int) $conversationId;

            // Only select an existing conversation.
            if (ChatConversation::query()->whereKey($conversationId)->exists()) {
                $this->selectConversation($conversationId);
            }
        }
    }

    private function authorizeAdmin(): User
    {
        $user = Auth::user();

        abort_unless($user instanceof User, 403);

        return $user;
    }

    public function selectConversation(int $conversationId): void
    {
        $this->authorizeAdmin();

        ChatConversation::findOrFail($conversationId);

        $this->selectedConversationId = $conversationId;
        $this->messageLimit = 50;
        $this->newMessage = '';

        $this->markClientMessagesRead();

        $this->dispatch('admin-chat-scroll-bottom');
    }

    public function markClientMessagesRead(): void
    {
        $this->authorizeAdmin();

        if (!$this->selectedConversationId) {
            return;
        }

        ChatMessage::query()
            ->where('conversation_id', $this->selectedConversationId)
            ->where('sender_type', 'client')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function sendMessage(ChatService $chatService): void
    {
        $admin = $this->authorizeAdmin();

        $this->validate([
            'selectedConversationId' => ['required', 'integer'],
            'newMessage' => ['required', 'string', 'max:5000'],
        ]);

        $message = trim($this->newMessage);

        if ($message === '') {
            $this->addError('newMessage', 'Please enter a message.');
            return;
        }

        $conversation = ChatConversation::findOrFail(
            $this->selectedConversationId
        );

        $chatService->sendMessage(
            $conversation,
            'admin',
            (int) $admin->id,
            $message
        );

        $this->newMessage = '';

        $this->markClientMessagesRead();

        $this->dispatch('admin-chat-scroll-bottom');
    }

    public function loadOlderMessages(): void
    {
        $this->authorizeAdmin();

        if (!$this->selectedConversationId) {
            return;
        }

        $this->messageLimit = min(
            $this->messageLimit + 50,
            500
        );

        $this->dispatch('admin-chat-older-loaded');
    }


    public function refreshSelectedConversation(): void
    {
        $this->authorizeAdmin();

        if (!$this->selectedConversationId) {
            return;
        }

        $this->markClientMessagesRead();
    }




    public function render()
    {
        $this->authorizeAdmin();

        $conversations = ChatConversation::query()
            ->with('client')
            ->withCount([
                'messages as unread_count' => function ($query) {
                    $query->where('sender_type', 'client')
                        ->whereNull('read_at');
                },
            ])
            ->when(trim($this->search) !== '', function ($query) {
                $search = trim($this->search);

                $query->where(function ($query) use ($search) {
                    $query->where('client_id', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($clientQuery) use ($search) {
                            $clientQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByRaw('COALESCE(last_message_at, created_at) DESC')
            ->limit(100)
            ->get();

        $selectedConversation = null;
        $messages = collect();
        $hasOlderMessages = false;

        if ($this->selectedConversationId) {
            $selectedConversation = ChatConversation::query()
                ->with('client')
                ->find($this->selectedConversationId);

            if (!$selectedConversation) {
                $this->selectedConversationId = null;
            } else {
                $messageQuery = ChatMessage::query()
                    ->where('conversation_id', $selectedConversation->id);

                $hasOlderMessages =
                    (clone $messageQuery)->count() > $this->messageLimit;

                $messages = $messageQuery
                    ->orderByDesc('id')
                    ->limit($this->messageLimit)
                    ->get()
                    ->reverse()
                    ->values();
            }
        }

        return view('livewire.chat.chat-inbox', [
            'conversations' => $conversations,
            'selectedConversation' => $selectedConversation,
            'messages' => $messages,
            'hasOlderMessages' => $hasOlderMessages,
        ])->layout('layouts.app', [
            'title' => 'Support Chat',
            'sub_title' => 'Client Conversations',
        ]);
    }
}