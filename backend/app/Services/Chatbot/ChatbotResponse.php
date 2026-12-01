<?php

namespace App\Services\Chatbot;

final class ChatbotResponse
{
    /**
     * Origin of the reply: the live AI provider, the help centre fallback, the
     * development fallback or a provider failure.
     */
    public function __construct(
        public readonly string $source,
        public readonly string $message,
    ) {}
}
