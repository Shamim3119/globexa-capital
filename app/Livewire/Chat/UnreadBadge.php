<?php

namespace App\Livewire\Chat;

use App\Models\ChatMessage;
use App\Models\ChatConversation;
use Livewire\Component;

class UnreadBadge extends Component
{
    public function render()
    {
        $unreadCount = ChatMessage::query()
            ->where('sender_type', 'client')
            ->whereNull('read_at')
            ->count();

        $latestMessage = ChatMessage::query()
            ->where('sender_type', 'client')
            ->orderByDesc('id')
            ->first();

        $latestClientMessageId = (int) ($latestMessage?->id ?? 0);

        $latestClientName = '';
        $latestMessagePreview = '';
        $latestConversationId = 0;

        if ($latestMessage) {
            $latestConversationId = (int) $latestMessage->conversation_id;

            $conversation = ChatConversation::query()
                ->with('client')
                ->find($latestConversationId);

            $latestClientName =
                $conversation?->client?->name ?? 'Client';

            $latestMessagePreview =
                mb_substr((string) $latestMessage->message, 0, 120);
        }

        return view('livewire.chat.unread-badge', [
            'unreadCount' => $unreadCount,
            'latestClientMessageId' => $latestClientMessageId,
            'latestClientName' => $latestClientName,
            'latestMessagePreview' => $latestMessagePreview,
            'latestConversationId' => $latestConversationId,
        ]);
    }
}