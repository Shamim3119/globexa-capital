<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Services\ChatService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use App\Services\ChatTypingService;

class ChatController extends Controller
{
    public function __construct(
        private ChatService $chatService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Resolve Authenticated Client
    |--------------------------------------------------------------------------
    */

    private function authenticatedClient(Request $request): ?Client
    {
        $user = $request->user();

        return $user instanceof Client ? $user : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Get Conversation
    |--------------------------------------------------------------------------
    */

    public function conversation(Request $request): JsonResponse
    {
        $client = $this->authenticatedClient($request);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $conversation = $this->chatService
            ->getOrCreateConversation($client);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $conversation->id,
                'client_id' => $conversation->client_id,
                'status' => $conversation->status,
                'last_message_at' => $conversation->last_message_at,
                'created_at' => $conversation->created_at,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Get Messages
    |--------------------------------------------------------------------------
    */

    public function messages(Request $request): JsonResponse
    {
        $client = $this->authenticatedClient($request);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'before_id' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $conversation = ChatConversation::where(
            'client_id',
            $client->id
        )->first();

        if (!$conversation) {
            return response()->json([
                'success' => true,
                'data' => [],
                'has_more' => false,
                'next_before_id' => null,
            ]);
        }

        $query = ChatMessage::where(
            'conversation_id',
            $conversation->id
        );

        if ($request->filled('before_id')) {
            $query->where(
                'id',
                '<',
                (int) $request->input('before_id')
            );
        }

        // Fetch newest 31 messages to determine has_more.
        // Eager-load attachment metadata to avoid N+1 queries.
        $records = $query
            ->with([
                'attachments:id,chat_message_id,original_name,mime_type,file_size',
            ])
            ->orderByDesc('id')
            ->limit(31)
            ->get();

        $hasMore = $records->count() > 30;

        $messages = $records
            ->take(30)
            ->reverse()
            ->values();

        return response()->json([
            'success' => true,
            'data' => $messages,
            'has_more' => $hasMore,
            'next_before_id' => $hasMore
                ? $messages->first()?->id
                : null,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Send Message
    |--------------------------------------------------------------------------
    */

    public function sendMessage(Request $request): JsonResponse
    {
        $client = $this->authenticatedClient($request);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $validated = $request->validate([
            'message' => [
                'required',
                'string',
                'max:5000',
                function ($attribute, $value, $fail) {
                    if (trim($value) === '') {
                        $fail('Message cannot be empty.');
                    }
                },
            ],
        ]);

        $conversation = $this->chatService
            ->getOrCreateConversation($client);

        $message = $this->chatService->sendMessage(
            $conversation,
            'client',
            (int) $client->id,
            $validated['message']
        );

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully.',
            'data' => $message,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | Mark Admin Messages As Read
    |--------------------------------------------------------------------------
    */

    public function markAsRead(Request $request): JsonResponse
    {
        $client = $this->authenticatedClient($request);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $conversation = ChatConversation::where(
            'client_id',
            $client->id
        )->first();

        if (!$conversation) {
            return response()->json([
                'success' => true,
                'updated_count' => 0,
            ]);
        }

        $updated = ChatMessage::where(
            'conversation_id',
            $conversation->id
        )
            ->where('sender_type', 'admin')
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'updated_count' => $updated,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Unread Count
    |--------------------------------------------------------------------------
    */

    public function unreadCount(Request $request): JsonResponse
    {
        $client = $this->authenticatedClient($request);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $conversation = ChatConversation::where(
            'client_id',
            $client->id
        )->first();

        $count = 0;

        if ($conversation) {
            $count = ChatMessage::where(
                'conversation_id',
                $conversation->id
            )
                ->where('sender_type', 'admin')
                ->whereNull('read_at')
                ->count();
        }

        return response()->json([
            'success' => true,
            'unread_count' => $count,
        ]);
    }




    /*
    |--------------------------------------------------------------------------
    | Admin Online / Offline Presence
    |--------------------------------------------------------------------------
    */

    public function adminPresence(Request $request): JsonResponse
    {
        $client = $this->authenticatedClient($request);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $now = now();

        // Admin heartbeat timeout: 90 seconds.
        $onlineTimeout = $now->copy()->subSeconds(90);

        // Admin inactivity timeout: 5 minutes.
        $idleTimeout = $now->copy()->subMinutes(5);

        // Find connected admins.
        $connectedAdmins = User::query()
            ->where('is_admin', 1)
            ->where('inactive', 0)
            ->whereNotNull('last_seen_at')
            ->where('last_seen_at', '>=', $onlineTimeout);

        // Check if at least one admin is connected.
        $connected = (clone $connectedAdmins)->exists();

        // Check if at least one connected admin is active.
        $active = (clone $connectedAdmins)
            ->whereNotNull('last_activity_at')
            ->where('last_activity_at', '>=', $idleTimeout)
            ->exists();

        // Determine admin presence status.
        if (!$connected) {
            $status = 'Offline';
        } elseif ($active) {
            $status = 'Online';
        } else {
            $status = 'Away';
        }

        // Get latest admin heartbeat.
        $lastSeenAt = User::query()
            ->where('is_admin', 1)
            ->where('inactive', 0)
            ->whereNotNull('last_seen_at')
            ->max('last_seen_at');

        // Get latest admin activity.
        $lastActivityAt = User::query()
            ->where('is_admin', 1)
            ->where('inactive', 0)
            ->whereNotNull('last_activity_at')
            ->max('last_activity_at');

        return response()->json([
            'success' => true,
            'data' => [
                'online' => $connected,
                'status' => $status,
                'last_seen_at' => $lastSeenAt,
                'last_activity_at' => $lastActivityAt,
                'checked_at' => $now->toIso8601String(),
            ],
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Update Client Typing Status
    |--------------------------------------------------------------------------
    */

    public function updateTyping(
        Request $request,
        ChatTypingService $typingService
    ): JsonResponse {

        $client = $this->authenticatedClient($request);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'typing' => ['required', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $conversation = ChatConversation::query()
            ->where('client_id', $client->id)
            ->first();

        if (!$conversation) {
            return response()->json([
                'success' => false,
                'message' => 'Chat conversation not found.',
            ], 404);
        }

        $typing = $validator->validated()['typing'];

        $typingService->setTyping(
            (int) $conversation->id,
            'client',
            (bool) $typing
        );

        return response()->json([
            'success' => true,
            'data' => [
                'typing' => (bool) $typing,
            ],
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Get Admin Typing Status
    |--------------------------------------------------------------------------
    */

    public function typingStatus(
        Request $request,
        ChatTypingService $typingService
    ): JsonResponse {

        $client = $this->authenticatedClient($request);

        if (!$client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $conversation = ChatConversation::query()
            ->where('client_id', $client->id)
            ->first();

        if (!$conversation) {
            return response()->json([
                'success' => true,
                'data' => [
                    'typing' => false,
                ],
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'typing' => $typingService->isTyping(
                    (int) $conversation->id,
                    'admin'
                ),
            ],
        ]);
    }
}