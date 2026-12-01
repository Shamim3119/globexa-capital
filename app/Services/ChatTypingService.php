<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;

class ChatTypingService
{
    private const TTL_SECONDS = 5;

    private function key(int $conversationId, string $senderType): string
    {
        if ($conversationId < 1) {
            throw new InvalidArgumentException('Invalid conversation ID.');
        }

        if (!in_array($senderType, ['client', 'admin'], true)) {
            throw new InvalidArgumentException('Invalid sender type.');
        }

        return "globexa:chat:typing:{$conversationId}:{$senderType}";
    }

    public function setTyping(
        int $conversationId,
        string $senderType,
        bool $typing
    ): void {
        $key = $this->key($conversationId, $senderType);

        if ($typing) {
            Cache::put($key, true, self::TTL_SECONDS);
        } else {
            Cache::forget($key);
        }
    }

    public function isTyping(
        int $conversationId,
        string $senderType
    ): bool {
        return Cache::get(
            $this->key($conversationId, $senderType),
            false
        ) === true;
    }
}