<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChatbotMessageRequest;
use App\Services\Chatbot\ChatbotResponse;
use App\Services\Chatbot\ChatbotService;
use Illuminate\Http\JsonResponse;

class ChatbotController extends Controller
{
    public function __construct(
        protected ChatbotService $chatbot,
    ) {}

    /**
     * Answer a visitor chatbot question using the configured AI provider.
     */
    public function chat(ChatbotMessageRequest $request): JsonResponse
    {
        /** @var ChatbotResponse $response */
        $response = $this->chatbot->respond(
            $request->string('question')->toString(),
            $this->history($request),
        );

        return response()->json([
            'message' => $response->message,
            'source' => $response->source,
        ]);
    }

    /**
     * Map the validated conversation history onto the assistant turn format,
     * keeping only the latest turns to bound context size.
     *
     * @return array<int, array{role: string, content: string}>
     */
    private function history(ChatbotMessageRequest $request): array
    {
        $turns = $request->validated('conversation_history');

        if (! is_array($turns)) {
            return [];
        }

        $history = [];

        foreach (array_slice($turns, -10, 10, true) as $turn) {
            if (! is_array($turn) || ! isset($turn['role'], $turn['content'])) {
                continue;
            }

            $history[] = [
                'role' => (string) $turn['role'],
                'content' => (string) $turn['content'],
            ];
        }

        return $history;
    }
}
