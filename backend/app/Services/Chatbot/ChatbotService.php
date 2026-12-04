<?php

namespace App\Services\Chatbot;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ChatbotService
{
    private const SOURCE_AI = 'ai';

    private const SOURCE_DEVELOPMENT = 'development';

    private const SOURCE_ERROR = 'error';

    /** Answered from the help centre because the AI provider is unavailable. */
    private const SOURCE_KNOWLEDGE = 'knowledge';

    /** How long a quota-limited provider is skipped before it is tried again. */
    private const COOLDOWN_SECONDS = 300;

    private const COOLDOWN_KEY = 'chatbot:provider-cooldown';

    /** Generic reply when the provider cannot be reached at all. */
    private const MESSAGE_UNAVAILABLE = 'The assistant is temporarily unavailable. Please try again in a moment.';

    /** The provider rejected the API key, so no answer can be generated. */
    private const MESSAGE_UNAUTHORIZED = 'The assistant is not configured correctly and cannot answer right now. Please contact us through the contact form.';

    /** The configured model does not exist (anymore) for this provider. */
    private const MESSAGE_MODEL_UNAVAILABLE = 'The assistant model is currently unavailable. Please try again later or contact us through the contact form.';

    /** The provider (or its quota) throttled the request. */
    private const MESSAGE_RATE_LIMITED = 'I am getting a lot of questions right now. Please wait a moment and try again.';

    /** The provider refused to answer the question, e.g. because of a safety filter. */
    private const MESSAGE_REJECTED = 'I could not answer that question. Please try rephrasing it, or contact us through the contact form.';

    public function __construct(
        protected ChatbotKnowledge $knowledge,
    ) {}

    /**
     * Whether an AI provider is configured and can be used for answers.
     *
     * An empty AI_PROVIDER means "no provider chosen", so the assistant must
     * answer from the help centre instead of calling a default endpoint with a
     * key that belongs to a different provider.
     */
    public function isConfigured(): bool
    {
        $provider = $this->provider();

        return $provider !== '' && $provider !== 'none' && $this->apiKey() !== '';
    }

    /**
     * The configured provider name, normalised so a stray space or capital in
     * AI_PROVIDER cannot break the check above or the base-URL lookup.
     */
    private function provider(): string
    {
        return strtolower(trim((string) config('chatbot.provider')));
    }

    /**
     * The API key without the surrounding whitespace editors like to add.
     */
    private function apiKey(): string
    {
        return trim((string) config('chatbot.api_key'));
    }

    /**
     * Answer a visitor question using the configured AI provider, or return a
     * clearly flagged development-mode response while no provider is configured.
     *
     * @param  array<int, array{role: string, content: string}>  $history
     */
    public function respond(string $question, array $history = []): ChatbotResponse
    {
        if (! $this->isConfigured()) {
            return $this->fromKnowledge($question) ?? new ChatbotResponse(
                source: self::SOURCE_DEVELOPMENT,
                message: 'I am currently in development mode, so I cannot generate an AI answer yet. Please try again once an AI provider API key is configured. Your question was: "'.$question.'". You can still browse the FAQ page or send us a direct message through the contact form.',
            );
        }

        // A provider that just reported an exceeded quota cannot answer, so do
        // not make the next visitors wait for a request that is bound to fail.
        if ($this->providerCoolingDown()) {
            return $this->fromKnowledge($question) ?? new ChatbotResponse(
                source: self::SOURCE_ERROR,
                message: self::MESSAGE_RATE_LIMITED,
            );
        }

        try {
            $answer = trim((string) $this->askProvider($question, $history));

            // The provider is healthy again; allow normal AI answers immediately.
            Cache::forget(self::COOLDOWN_KEY);

            return new ChatbotResponse(
                source: self::SOURCE_AI,
                message: $answer,
            );
        } catch (ChatbotProviderException $exception) {
            // The provider detail (status, error message) is logged so a failing
            // key, model name or quota can be diagnosed from storage/logs.
            Log::warning('Chatbot AI provider request failed: '.$exception->getMessage());

            if ($this->isQuotaStatus($exception->status)) {
                Cache::put(self::COOLDOWN_KEY, true, self::COOLDOWN_SECONDS);
                Log::warning('Chatbot AI provider quota exceeded; answering from the help centre for the next '.self::COOLDOWN_SECONDS.' seconds.');
            }

            return $this->fromKnowledge($question) ?? new ChatbotResponse(
                source: self::SOURCE_ERROR,
                message: $this->errorMessage($exception->status),
            );
        } catch (Throwable $exception) {
            Log::warning('Chatbot AI provider request failed: '.$exception->getMessage());

            return $this->fromKnowledge($question) ?? new ChatbotResponse(
                source: self::SOURCE_ERROR,
                message: self::MESSAGE_UNAVAILABLE,
            );
        }
    }

    /**
     * Whether the provider is inside a quota cooldown and should be skipped.
     */
    private function providerCoolingDown(): bool
    {
        return Cache::has(self::COOLDOWN_KEY);
    }

    /**
     * Statuses that mean "the account is out of quota", not "this request was
     * malformed"; repeating them immediately can never succeed.
     */
    private function isQuotaStatus(int $status): bool
    {
        return in_array($status, [402, 429], true);
    }

    /**
     * Answer from the help centre when the AI provider cannot be used, so the
     * assistant never leaves a visitor without a reply.
     */
    private function fromKnowledge(string $question): ?ChatbotResponse
    {
        $answer = $this->knowledge->search($question);

        if ($answer === null) {
            return null;
        }

        return new ChatbotResponse(
            source: self::SOURCE_KNOWLEDGE,
            message: $answer."\n\nThis answer comes from our help centre. Book a consultation if you need advice about your own case.",
        );
    }

    /**
     * Map a provider HTTP status onto a reply a visitor can act on.
     */
    private function errorMessage(int $status): string
    {
        return match (true) {
            in_array($status, [401, 403], true) => self::MESSAGE_UNAUTHORIZED,
            $status === 404 => self::MESSAGE_MODEL_UNAVAILABLE,
            $status === 429 => self::MESSAGE_RATE_LIMITED,
            in_array($status, [400, 422], true) => self::MESSAGE_REJECTED,
            default => self::MESSAGE_UNAVAILABLE,
        };
    }

    /**
     * Send the conversation context and the latest question to the configured
     * provider and return the generated answer text.
     *
     * @param  array<int, array{role: string, content: string}>  $history
     */
    private function askProvider(string $question, array $history): string
    {
        $context = $this->knowledge->context();
        $messages = [
            ['role' => 'system', 'content' => $this->systemPrompt($context)],
        ];

        foreach ($history as $turn) {
            $messages[] = ['role' => $turn['role'], 'content' => $turn['content']];
        }

        $messages[] = ['role' => 'user', 'content' => $question];

        // The provider call happens inside a web request, so PHP's own
        // max_execution_time (commonly 30s) would abort the request with a fatal
        // error before our own timeout can be reported. Give the request enough
        // headroom to finish, or fail gracefully, on slow provider answers.
        set_time_limit((int) config('chatbot.timeout', 30) + 15);

        $response = $this->postWithRetry($this->payload($messages));

        if ($response->failed()) {
            throw new ChatbotProviderException($response->status(), $this->providerError($response));
        }

        $content = $response->json('choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            throw new RuntimeException('The AI provider returned an empty response.');
        }

        return trim($content);
    }

    /**
     * Send the chat completion request, retrying once when the connection fails
     * before any data is received (a DNS blip or a refused connection is
     * transient). Timeouts are deliberately not retried: they would double the
     * visitor's wait without making the answer any more likely.
     *
     * @param  array<string, mixed>  $payload
     */
    private function postWithRetry(array $payload): Response
    {
        try {
            return $this->post($payload);
        } catch (ConnectionException $exception) {
            if (! $this->isRetryableConnectionError($exception)) {
                throw $exception;
            }

            Log::info('Retrying the chatbot AI provider request after a connection error: '.$exception->getMessage());

            return $this->post($payload);
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function post(array $payload): Response
    {
        return Http::timeout((int) config('chatbot.timeout', 30))
            ->connectTimeout((int) config('chatbot.connect_timeout', 10))
            ->baseUrl(rtrim($this->baseUrl(), '/'))
            ->withHeaders([
                'Authorization' => 'Bearer '.$this->apiKey(),
                'Content-Type' => 'application/json',
            ])
            ->post('/chat/completions', $payload);
    }

    /**
     * Only transport errors that happen before the request reaches the provider
     * are worth repeating.
     */
    private function isRetryableConnectionError(ConnectionException $exception): bool
    {
        $message = strtolower($exception->getMessage());

        foreach (['could not resolve host', 'connection refused', 'failed to connect', 'curl error 6', 'curl error 7'] as $needle) {
            if (str_contains($message, $needle)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Build the provider request body, sending optional tuning parameters only
     * when they are configured.
     *
     * @param  array<int, array{role: string, content: string}>  $messages
     * @return array<string, mixed>
     */
    private function payload(array $messages): array
    {
        $payload = [
            'model' => trim((string) config('chatbot.model')),
            'temperature' => (float) config('chatbot.temperature'),
            'messages' => $messages,
        ];

        $reasoningEffort = trim((string) config('chatbot.reasoning_effort'));

        if ($reasoningEffort !== '') {
            $payload['reasoning_effort'] = $reasoningEffort;
        }

        return $payload;
    }

    /**
     * Extract the provider's own explanation for a failed request so the log
     * records why it was rejected instead of only the status code.
     */
    private function providerError(Response $response): string
    {
        // OpenAI-style providers return {"error": {"message": ...}}, while
        // Gemini's OpenAI-compatible endpoint wraps the same object in a list.
        $message = $response->json('error.message') ?? $response->json('0.error.message');

        if (! is_string($message) || trim($message) === '') {
            $message = $response->body();
        }

        return Str::limit(trim($message), 300);
    }

    /**
     * Resolve the provider API root: an explicit AI_BASE_URL wins, otherwise a
     * sensible default is derived from the configured provider so common
     * setups only need AI_PROVIDER, AI_API_KEY and AI_MODEL.
     */
    private function baseUrl(): string
    {
        // Trimmed: an .env line such as "AI_BASE_URL= https://..." would
        // otherwise build an invalid request URL and every answer would fail.
        $configured = trim((string) config('chatbot.base_url'));

        if ($configured !== '') {
            return $configured;
        }

        return match ($this->provider()) {
            'google', 'gemini' => 'https://generativelanguage.googleapis.com/v1beta/openai',
            default => 'https://api.openai.com/v1',
        };
    }

    /**
     * Build the system prompt that grounds the assistant in the website
     * knowledge base and the business rules it must respect.
     *
     * @param  array<string, mixed>  $context
     */
    private function systemPrompt(array $context): string
    {
        $business = $context['business'];

        return 'You are the AI assistant of '.$business['name'].', an international education consultancy in Nepal. '
            .'Your task is to help prospective students and their parents with questions about studying abroad. '
            .'Answer using only the supplied knowledge. Never invent facts, prices, policies or outcomes. '
            .'The knowledge base includes our study destinations (with admission requirements), partner universities, courses, services and FAQs — mention specific destinations, universities and courses by name when they help. '
            .'If exact tuition or living costs are not in the knowledge base, say that fees vary by institution and course and suggest booking a consultation for current figures. '
            .'If the answer is not known, say so honestly and suggest booking a consultation. '
            .'Admission, scholarship and visa decisions are made by universities and government authorities, not by the consultancy. '
            .'Keep answers concise, friendly and actionable. '
            ."\n\nFormatting rules (the answer is shown in a small chat bubble): "
            ."\n- When the answer involves steps, a process, options or several points, put EACH point on its own line. "
            .'Number sequential steps as an ordered list, one step per line: "1. First step", "2. Second step", and so on. '
            .'Use "- " bullets for non-sequential points. Never merge several steps into one paragraph or one line. '
            ."\n- Start with a one-line introduction, then the list, then at most one short closing sentence. "
            ."\n- Plain text only: no markdown headers, no tables, no code blocks. You may use **bold** for key terms and *italic* for emphasis. "
            ."\n- Keep it under about 120 words unless the user explicitly asks for detail. "
            .'Knowledge base: '.json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
