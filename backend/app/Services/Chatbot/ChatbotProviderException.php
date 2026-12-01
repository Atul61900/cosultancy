<?php

namespace App\Services\Chatbot;

use RuntimeException;

/**
 * Raised when the AI provider answers with a non-successful HTTP status.
 *
 * The provider status is carried separately so the chatbot can turn known
 * failures (bad credentials, unknown model, quota) into an accurate reply
 * instead of a generic "temporarily unavailable" message, while the message
 * itself is detailed enough to be useful in the application log.
 */
final class ChatbotProviderException extends RuntimeException
{
    public function __construct(
        public readonly int $status,
        string $detail = '',
    ) {
        $detail = trim($detail);

        parent::__construct(
            'The AI provider request failed with HTTP '.$status.($detail !== '' ? ': '.$detail : '.'),
        );
    }
}
