<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ChatAttachment;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
 
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatAttachmentController extends Controller
{
    public function upload(Request $request): JsonResponse
    {
        $client = $request->user();

        if (!$client instanceof Client) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized client access.',
            ], 403);
        }

        $validated = $request->validate([
            'file' => [
                'required',
                File::types([
                    'jpg', 'jpeg', 'png', 'webp',
                    'pdf', 'doc', 'docx', 'xls', 'xlsx',
                ])->max('10mb'),
            ],
        ]);

        $file = $validated['file'];

        // Use private Laravel storage.
        $disk = 'local';

        // Laravel generates a random filename.
        $path = $file->store('chat-attachments', $disk);

        if (!$path) {
            return response()->json([
                'success' => false,
                'message' => 'File upload failed.',
            ], 500);
        }

        try {
            $result = DB::transaction(function () use (
                $client,
                $file,
                $disk,
                $path
            ) {
                $conversation = ChatConversation::query()
                    ->where('client_id', $client->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $message = ChatMessage::create([
                    'conversation_id' => $conversation->id,
                    'sender_type' => 'client',
                    'sender_id' => $client->id,
                    'message' => 'Attachment',
                    'read_at' => null,
                ]);

                $attachment = ChatAttachment::create([
                    'chat_message_id' => $message->id,
                    'disk' => $disk,
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);

                $conversation->update([
                    'status' => 'open',
                    'last_message_at' => $message->created_at,
                ]);

                return [
                    'message' => $message,
                    'attachment' => $attachment,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Attachment uploaded successfully.',
                'data' => $result,
            ], 201);

        } catch (\Throwable $e) {
            Storage::disk($disk)->delete($path);

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to save attachment.',
            ], 500);
        }
    }

    /**
     * Validate a chat attachment's private storage location.
     */
    private function validateAttachmentPath(ChatAttachment $attachment): void
    {
        abort_unless(
            $attachment->disk === 'local',
            404,
            'Attachment not found.'
        );

        $path = $attachment->file_path;

        abort_unless(
            is_string($path)
            && preg_match(
                '~\Achat-attachments/[A-Za-z0-9_-]+\.[A-Za-z0-9]+\z~D',
                $path
            ) === 1,
            404,
            'Invalid attachment path.'
        );
    }

    /**
     * Download an attachment belonging to the authenticated client.
     */
 
    public function download(
        Request $request,
        int $attachmentId
    ): StreamedResponse {

        $client = $request->user();

        if (!$client instanceof Client) {
            abort(403, 'Unauthorized client access.');
        }

        // Only find attachments belonging to this client's conversation.
        $attachment = ChatAttachment::query()
            ->whereKey($attachmentId)
            ->whereHas('message.conversation', function ($query) use ($client) {
                $query->where('client_id', $client->id);
            })
            ->firstOrFail();

        // Validate private storage path.
        $this->validateAttachmentPath($attachment);

        $disk = Storage::disk('local');

        if (!$disk->exists($attachment->file_path)) {
            abort(404, 'Attachment file not found.');
        }

        return $disk->download(
            $attachment->file_path,
            $attachment->original_name,
            [
                'Content-Type' => 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }


    /**
     * Secure attachment download for authenticated admin users.
     */
    public function adminDownload(
        Request $request,
        int $attachmentId
    ): StreamedResponse {

        $user = $request->user();

        abort_unless(
            $user instanceof \App\Models\User
            && (int) $user->is_admin === 1,
            403,
            'Unauthorized admin access.'
        );

        $attachment = ChatAttachment::query()
            ->whereKey($attachmentId)
            ->whereHas('message.conversation')
            ->firstOrFail();

        // Validate private storage path.
        $this->validateAttachmentPath($attachment);

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($attachment->file_path),
            404,
            'Attachment file not found.'
        );

        return $disk->download(
            $attachment->file_path,
            $attachment->original_name,
            [
                'Content-Type' => 'application/octet-stream',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }


    /**
     * Secure inline preview for admin chat attachments.
     * Supported formats: JPG, JPEG, PNG, WebP, PDF.
     */
    public function adminPreview(
        Request $request,
        int $attachmentId
    ): StreamedResponse {

 
        $user = $request->user();

        abort_unless(
            $user instanceof \App\Models\User
            && (int) $user->is_admin === 1,
            403,
            'Unauthorized admin access.'
        );

        $attachment = ChatAttachment::query()
            ->whereKey($attachmentId)
            ->whereHas('message.conversation')
            ->firstOrFail();

        // Validate private storage path.
        $this->validateAttachmentPath($attachment);

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($attachment->file_path),
            404,
            'Attachment file not found.'
        );

        $extension = strtolower(
            pathinfo($attachment->original_name, PATHINFO_EXTENSION)
        );

        $allowedMimeTypes = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp',
            'pdf'  => 'application/pdf',
        ];

        abort_unless(
            isset($allowedMimeTypes[$extension]),
            415,
            'Preview is not supported for this file type.'
        );

        $mimeType = $allowedMimeTypes[$extension];

        // Ensure the stored file is actually an allowed preview format.
        $stream = $disk->readStream($attachment->file_path);

        abort_if(
            $stream === false,
            404,
            'Unable to read attachment.'
        );

        $signature = fread($stream, 32);
        fclose($stream);

        $validSignature = match ($extension) {
            'jpg', 'jpeg' => str_starts_with($signature, "\xFF\xD8\xFF"),
            'png' => str_starts_with($signature, "\x89PNG\r\n\x1A\n"),
            'webp' => substr($signature, 0, 4) === 'RIFF'
                && substr($signature, 8, 4) === 'WEBP',
            'pdf' => str_starts_with($signature, '%PDF-'),
            default => false,
        };

        abort_unless(
            $validSignature,
            415,
            'Invalid preview file format.'
        );

        return $disk->response(
            $attachment->file_path,
            $attachment->original_name,
            [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
                'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
            ],
            'inline'
        );
    }
}