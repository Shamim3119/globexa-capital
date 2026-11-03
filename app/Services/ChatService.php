<?php

namespace App\Services;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\Client;
use Illuminate\Support\Facades\DB;

class ChatService
{
    public function getOrCreateConversation(Client $client): ChatConversation
    {
        return DB::transaction(function () use ($client) {

            // Lock the client row to prevent duplicate conversations
            // when Web and Mobile send requests simultaneously.
            Client::whereKey($client->id)
                ->lockForUpdate()
                ->firstOrFail();

            $conversation = ChatConversation::firstOrCreate(
                ['client_id' => $client->id],
                [
                    'assigned_admin_id' => null,
                    'status' => 'open',
                ]
            );

            return $conversation;
        });
    }

    public function sendMessage(
        ChatConversation $conversation,
        string $senderType,
        int $senderId,
        string $message
    ): ChatMessage {

        if (!in_array($senderType, ['client', 'admin'], true)) {
            throw new \InvalidArgumentException(
                'Invalid chat sender type.'
            );
        }

        $message = trim($message);

        if ($message === '') {
            throw new \InvalidArgumentException(
                'Message cannot be empty.'
            );
        }

        return DB::transaction(function () use (
            $conversation,
            $senderType,
            $senderId,
            $message
        ) {

            $conversation = ChatConversation::whereKey(
                $conversation->id
            )->lockForUpdate()->firstOrFail();

            if ($senderType === 'client'
                && (int) $conversation->client_id !== $senderId) {
                throw new \Illuminate\Auth\Access\AuthorizationException(
                    'You cannot send messages to this conversation.'
                );
            }

            $chatMessage = ChatMessage::create([
                'conversation_id' => $conversation->id,
                'sender_type' => $senderType,
                'sender_id' => $senderId,
                'message' => $message,
                'read_at' => null,
            ]);

            $conversation->update([
                'status' => 'open',
                'last_message_at' => $chatMessage->created_at,
            ]);

            return $chatMessage;
        });
    }
}