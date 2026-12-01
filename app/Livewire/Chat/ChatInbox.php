<?php

namespace App\Livewire\Chat;

use App\Models\ChatAttachment;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\ChatService;
use App\Services\ChatTypingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Livewire\Component;
use Livewire\WithFileUploads;

class ChatInbox extends Component
{
    use WithFileUploads;

    public ?int $selectedConversationId = null;
    public string $search = '';
    public string $newMessage = '';
    public bool $clientIsTyping = false;
    public int $messageLimit = 50;
    

    // Livewire temporary upload. Do not assign a permanent path directly.
    public $attachmentFile = null;
    // Step 31.6.7.5: Attachment upload notification
    public string $attachmentSuccessMessage = '';

    public function mount(): void
    {
        $this->authorizeAdmin();

        $conversationId = request()->query('conversation');

        if (
            is_scalar($conversationId) &&
            filter_var($conversationId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false
        ) {
            $conversationId = (int) $conversationId;

            if (ChatConversation::query()->whereKey($conversationId)->exists()) {
                $this->selectConversation($conversationId);
            }
        }
    }

    private function authorizeAdmin(): User
    {
        $user = Auth::user();

        abort_unless(
            $user instanceof User && (int) $user->is_admin === 1,
            403,
            'Unauthorized admin access.'
        );

        return $user;
    }

    public function selectConversation(int $conversationId): void
    {
        $this->authorizeAdmin();
        ChatConversation::findOrFail($conversationId);

        $this->selectedConversationId = $conversationId;
        $this->messageLimit = 50;
        $this->newMessage = '';
        $this->attachmentFile = null;
        $this->attachmentSuccessMessage = '';
        $this->resetValidation('attachmentFile');
        $this->clientIsTyping = false;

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

    public function sendMessage(ChatService $chatService, ChatTypingService $typingService): void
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

        $conversation = ChatConversation::findOrFail($this->selectedConversationId);

        $chatService->sendMessage($conversation, 'admin', (int) $admin->id, $message);

        $this->newMessage = '';
        $typingService->setTyping((int) $conversation->id, 'admin', false);
        $this->markClientMessagesRead();
        $this->dispatch('admin-chat-scroll-bottom');
    }

    /**
     * Upload a private attachment from the authenticated admin to the selected client.
     * Requires a Livewire input bound to attachmentFile (added in the next step).
     */
    /**
     * Upload a private attachment from Admin to Client.
     */
    public function uploadAttachment(ChatTypingService $typingService): void
    {
        $admin = $this->authorizeAdmin();

        // Clear previous success notification
        $this->attachmentSuccessMessage = '';

        $this->validate([
            'selectedConversationId' => ['required', 'integer'],
            'attachmentFile' => [
                'required',
                File::types([
                    'jpg', 'jpeg', 'png', 'webp',
                    'pdf', 'doc', 'docx', 'xls', 'xlsx'
                ])->max('10mb'),
            ],
        ]);

        $conversation = ChatConversation::findOrFail(
            $this->selectedConversationId
        );

        $file = $this->attachmentFile;

        // IMPORTANT: Read metadata BEFORE storing the file.
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType();
        $fileSize = $file->getSize();

        $disk = 'local';
        $path = null;

        try {

            // Store file in private local storage.
            $path = $file->store('chat-attachments', $disk);

            if (!$path) {
                throw new \RuntimeException('Attachment storage failed.');
            }

            DB::transaction(function () use (
                $conversation,
                $admin,
                $originalName,
                $mimeType,
                $fileSize,
                $disk,
                $path
            ) {

                $lockedConversation = ChatConversation::query()
                    ->whereKey($conversation->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $message = ChatMessage::create([
                    'conversation_id' => $lockedConversation->id,
                    'sender_type' => 'admin',
                    'sender_id' => (int) $admin->id,
                    'message' => 'Attachment',
                    'read_at' => null,
                ]);

                ChatAttachment::create([
                    'chat_message_id' => $message->id,
                    'disk' => $disk,
                    'file_path' => $path,
                    'original_name' => $originalName,
                    'mime_type' => $mimeType,
                    'file_size' => $fileSize,
                ]);

                $lockedConversation->update([
                    'status' => 'open',
                    'last_message_at' => $message->created_at,
                ]);

            });

        } catch (\Throwable $e) {

            if ($path) {
                Storage::disk($disk)->delete($path);
            }

            report($e);

            $this->addError(
                'attachmentFile',
                'Unable to save attachment. Please try again.'
            );

            return;
        }

        // Reset file input.
        $this->attachmentFile = null;

        $this->resetValidation('attachmentFile');

        // Stop typing indicator.
        $typingService->setTyping(
            (int) $conversation->id,
            'admin',
            false
        );

        $this->markClientMessagesRead();

        // Show success only after attachment is saved successfully
        $this->attachmentSuccessMessage = 'Attachment uploaded successfully.';

        $this->dispatch('admin-chat-scroll-bottom');
    }

    public function loadOlderMessages(): void
    {
        $this->authorizeAdmin();
        if (!$this->selectedConversationId) {
            return;
        }

        $this->messageLimit = min($this->messageLimit + 50, 500);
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

        // Step 31.6.8.4: Total unread client messages
        $totalUnreadMessages = ChatMessage::query()
            ->where('sender_type', 'client')
            ->whereNull('read_at')
            ->count();

        $conversations = ChatConversation::query()
            ->with('client')
            ->withCount([
                'messages as unread_count' => function ($query) {
                    $query->where('sender_type', 'client')->whereNull('read_at');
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

                $hasOlderMessages = (clone $messageQuery)->count() > $this->messageLimit;

                $messages = $messageQuery
                    ->with(['attachments:id,chat_message_id,original_name,mime_type,file_size'])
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
            'totalUnreadMessages' => $totalUnreadMessages,
        ])->layout('layouts.app', [
            'title' => 'Support Chat',
            'sub_title' => 'Client Conversations',
        ]);
    }

    public function updateAdminTyping(bool $typing, ChatTypingService $typingService): void
    {
        $this->authorizeAdmin();
        if (!$this->selectedConversationId) {
            return;
        }

        $conversation = ChatConversation::find($this->selectedConversationId);
        if (!$conversation) {
            return;
        }

        $typingService->setTyping((int) $conversation->id, 'admin', $typing);
    }

    public function refreshClientTyping(ChatTypingService $typingService): void
    {
        $this->authorizeAdmin();
        if (!$this->selectedConversationId) {
            $this->clientIsTyping = false;
            return;
        }

        $this->clientIsTyping = $typingService->isTyping(
            (int) $this->selectedConversationId,
            'client'
        );
    }
}