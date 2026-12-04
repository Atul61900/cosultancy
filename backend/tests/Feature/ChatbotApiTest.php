<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\University;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ChatbotApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_responds_in_development_mode_without_ai_configuration(): void
    {
        config([
            'chatbot.provider' => 'none',
            'chatbot.api_key' => null,
            'chatbot.model' => 'gpt-4o-mini',
            'chatbot.base_url' => null,
            'chatbot.temperature' => 0.4,
        ]);

        $response = $this->postJson('/api/chatbot', [
            'question' => 'How do I book a consultation?',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['message', 'source'])
            ->assertJsonPath('source', 'development');

        $this->assertStringContainsString('development mode', $response->json('message'));
    }

    public function test_chatbot_rejects_empty_questions(): void
    {
        $this->postJson('/api/chatbot', [
            'question' => '',
        ])->assertStatus(422)->assertJsonValidationErrors('question');
    }

    public function test_chatbot_rejects_questions_over_the_length_limit(): void
    {
        $this->postJson('/api/chatbot', [
            'question' => str_repeat('a', 1001),
        ])->assertStatus(422)->assertJsonValidationErrors('question');
    }

    public function test_chatbot_returns_provider_answer_when_ai_is_configured(): void
    {
        config([
            'chatbot.provider' => 'openai',
            'chatbot.api_key' => 'test-api-key',
            'chatbot.model' => 'test-model',
            'chatbot.base_url' => null,
            'chatbot.temperature' => 0.4,
        ]);

        Http::fake([
            '*/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'You can book a consultation from the Book a Consultation page.']],
                ],
            ]),
        ]);

        $this->postJson('/api/chatbot', [
            'question' => 'How do I book a consultation?',
        ])
            ->assertOk()
            ->assertJsonStructure(['message', 'source'])
            ->assertJsonPath('source', 'ai')
            ->assertJsonPath('message', 'You can book a consultation from the Book a Consultation page.');
    }

    public function test_chatbot_system_prompt_includes_catalogue_knowledge(): void
    {
        config([
            'chatbot.provider' => 'openai',
            'chatbot.api_key' => 'test-api-key',
            'chatbot.model' => 'test-model',
            'chatbot.base_url' => null,
            'chatbot.temperature' => 0.4,
        ]);

        Destination::factory()->create(['name' => 'Testland', 'slug' => 'testland']);
        Destination::factory()->draft()->create(['name' => 'Hiddenland', 'slug' => 'hiddenland']);
        University::factory()->create(['name' => 'Test University', 'slug' => 'test-university']);
        Course::factory()->create(['title' => 'Test Course', 'slug' => 'test-course']);
        Faq::factory()->create(['question' => 'Test question?', 'answer' => 'Test answer.']);

        Http::fake([
            '*/chat/completions' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'ok']],
                ],
            ]),
        ]);

        $this->postJson('/api/chatbot', [
            'question' => 'Where can I study?',
        ])->assertOk()->assertJsonPath('source', 'ai');

        Http::assertSent(function (Request $request): bool {
            $system = (string) ($request['messages'][0]['content'] ?? '');

            return str_contains($system, 'Testland')
                && ! str_contains($system, 'Hiddenland')
                && str_contains($system, 'Test University')
                && str_contains($system, 'Test Course')
                && str_contains($system, 'Test question?');
        });
    }

    public function test_chatbot_reports_a_configuration_problem_when_the_provider_rejects_the_key(): void
    {
        $this->configureAi();

        Http::fake([
            '*/chat/completions' => Http::response([
                'error' => ['message' => 'API key not valid. Please pass a valid API key.'],
            ], 401),
        ]);

        $this->postJson('/api/chatbot', [
            'question' => 'Which countries can I study in?',
        ])
            ->assertOk()
            ->assertJsonPath('source', 'error')
            ->assertJsonPath('message', 'The assistant is not configured correctly and cannot answer right now. Please contact us through the contact form.');
    }

    public function test_chatbot_reports_rate_limiting_when_the_provider_throttles_the_request(): void
    {
        $this->configureAi();

        Http::fake([
            '*/chat/completions' => Http::response([
                'error' => ['message' => 'Resource has been exhausted (e.g. check quota).'],
            ], 429),
        ]);

        $this->postJson('/api/chatbot', [
            'question' => 'What documents do I need?',
        ])
            ->assertOk()
            ->assertJsonPath('source', 'error')
            ->assertJsonPath('message', 'I am getting a lot of questions right now. Please wait a moment and try again.');
    }

    public function test_chatbot_logs_the_provider_status_and_reason_for_failed_requests(): void
    {
        Log::spy();
        $this->configureAi();

        Http::fake([
            '*/chat/completions' => Http::response([
                'error' => ['message' => 'Model not found: test-model'],
            ], 404),
        ]);

        $this->postJson('/api/chatbot', [
            'question' => 'Are there scholarships available?',
        ])->assertOk()->assertJsonPath('source', 'error');

        Log::shouldHaveReceived('warning')
            ->withArgs(fn (string $message): bool => str_contains($message, 'HTTP 404')
                && str_contains($message, 'Model not found: test-model'))
            ->once();
    }

    public function test_chatbot_logs_array_shaped_provider_errors(): void
    {
        Log::spy();
        $this->configureAi(['chatbot.provider' => 'google']);

        Http::fake([
            '*/chat/completions' => Http::response([
                ['error' => ['message' => 'This model models/test-model is not found.']],
            ], 404),
        ]);

        $this->postJson('/api/chatbot', [
            'question' => 'Which courses are available?',
        ])->assertOk()->assertJsonPath('source', 'error');

        Log::shouldHaveReceived('warning')
            ->withArgs(fn (string $message): bool => str_contains($message, 'HTTP 404')
                && str_contains($message, 'This model models/test-model is not found.'))
            ->once();
    }

    public function test_chatbot_sends_reasoning_effort_only_when_it_is_configured(): void
    {
        $this->configureAi();

        Http::fake([
            '*/chat/completions' => Http::response([
                'choices' => [['message' => ['content' => 'ok']]],
            ]),
        ]);

        $this->postJson('/api/chatbot', ['question' => 'Hello'])->assertOk();

        Http::assertSent(fn (Request $request): bool => ! array_key_exists('reasoning_effort', $request->data()));

        $this->configureAi(['chatbot.reasoning_effort' => 'low']);

        $this->postJson('/api/chatbot', ['question' => 'Hello again'])->assertOk();

        Http::assertSent(fn (Request $request): bool => ($request['reasoning_effort'] ?? null) === 'low');
    }

    public function test_chatbot_answers_from_the_help_centre_when_the_provider_setting_is_blank(): void
    {
        config([
            'chatbot.provider' => '',
            'chatbot.api_key' => 'test-api-key',
        ]);

        Http::fake();

        $this->postJson('/api/chatbot', ['question' => 'Hello'])
            ->assertOk()
            ->assertJsonPath('source', 'development');

        // A blank provider must not fall back to a default endpoint: the key
        // probably belongs to another provider, so the call could only fail.
        Http::assertNothingSent();
    }

    public function test_chatbot_trims_whitespace_from_the_provider_configuration(): void
    {
        config([
            'chatbot.provider' => ' openai ',
            'chatbot.api_key' => ' test-api-key ',
            'chatbot.model' => ' test-model ',
            'chatbot.base_url' => ' https://api.example.com/v1 ',
            'chatbot.temperature' => 0.4,
        ]);

        Http::fake([
            '*' => Http::response([
                'choices' => [['message' => ['content' => 'Trimmed answer']]],
            ]),
        ]);

        $this->postJson('/api/chatbot', ['question' => 'Hello'])
            ->assertOk()
            ->assertJsonPath('source', 'ai')
            ->assertJsonPath('message', 'Trimmed answer');

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://api.example.com/v1/chat/completions'
            && ($request['model'] ?? null) === 'test-model'
            && $request->hasHeader('Authorization', 'Bearer test-api-key'));
    }

    public function test_chatbot_answers_from_the_help_centre_when_ai_is_not_configured(): void
    {
        config([
            'chatbot.provider' => 'none',
            'chatbot.api_key' => null,
        ]);

        Faq::factory()->create([
            'question' => 'Do I need a visa to study abroad?',
            'answer' => 'Yes, every destination requires a student visa; we guide you through the paperwork.',
        ]);

        $response = $this->postJson('/api/chatbot', [
            'question' => 'Do I need a visa?',
        ]);

        $response->assertOk()->assertJsonPath('source', 'knowledge');

        $this->assertStringContainsString('student visa', (string) $response->json('message'));
    }

    public function test_chatbot_falls_back_to_the_help_centre_when_the_provider_fails(): void
    {
        $this->configureAi();

        Faq::factory()->create([
            'question' => 'How much does a consultation cost?',
            'answer' => 'The first counselling session is free of charge.',
        ]);

        Http::fake([
            '*/chat/completions' => Http::response(['error' => ['message' => 'Server error']], 500),
        ]);

        $response = $this->postJson('/api/chatbot', [
            'question' => 'How much is the consultation?',
        ]);

        $response->assertOk()->assertJsonPath('source', 'knowledge');

        $this->assertStringContainsString('first counselling session is free', (string) $response->json('message'));
    }

    public function test_chatbot_does_not_answer_an_unrelated_question_from_the_help_centre(): void
    {
        $this->configureAi();

        Faq::factory()->create([
            'question' => 'Do I need a visa to study abroad?',
            'answer' => 'Yes, every destination requires a student visa.',
        ]);

        Http::fake([
            '*/chat/completions' => Http::response(['error' => ['message' => 'Server error']], 500),
        ]);

        $this->postJson('/api/chatbot', [
            'question' => 'Who won the football world cup?',
        ])
            ->assertOk()
            ->assertJsonPath('source', 'error')
            ->assertJsonPath('message', 'The assistant is temporarily unavailable. Please try again in a moment.');
    }

    public function test_chatbot_skips_the_provider_while_the_quota_cooldown_is_active(): void
    {
        $this->configureAi();

        Http::fake([
            '*/chat/completions' => Http::response(['error' => ['message' => 'You exceeded your current quota.']], 429),
        ]);

        $this->postJson('/api/chatbot', ['question' => 'What documents do I need?'])
            ->assertOk()
            ->assertJsonPath('source', 'error')
            ->assertJsonPath('message', 'I am getting a lot of questions right now. Please wait a moment and try again.');

        // The second question must be answered without another provider call.
        $this->postJson('/api/chatbot', ['question' => 'What documents do I need?'])
            ->assertOk()
            ->assertJsonPath('source', 'error')
            ->assertJsonPath('message', 'I am getting a lot of questions right now. Please wait a moment and try again.');

        Http::assertSentCount(1);
    }

    public function test_chatbot_tries_the_provider_again_after_the_cooldown_expires(): void
    {
        $this->configureAi();

        Http::fakeSequence()
            ->push(['error' => ['message' => 'You exceeded your current quota.']], 429)
            ->push(['choices' => [['message' => ['content' => 'Back online']]]], 200);

        $this->postJson('/api/chatbot', ['question' => 'Hello'])->assertOk()->assertJsonPath('source', 'error');

        $this->travel(5)->minutes();

        $this->postJson('/api/chatbot', ['question' => 'Hello again'])
            ->assertOk()
            ->assertJsonPath('source', 'ai')
            ->assertJsonPath('message', 'Back online');

        Http::assertSentCount(2);
    }

    public function test_chatbot_retries_a_transient_connection_failure(): void
    {
        $this->configureAi();

        $attempts = 0;

        Http::fake(function () use (&$attempts) {
            $attempts++;

            if ($attempts === 1) {
                throw new ConnectionException('cURL error 6: Could not resolve host: generativelanguage.googleapis.com');
            }

            return Http::response([
                'choices' => [['message' => ['content' => 'Recovered answer']]],
            ]);
        });

        $this->postJson('/api/chatbot', ['question' => 'Hello'])
            ->assertOk()
            ->assertJsonPath('source', 'ai')
            ->assertJsonPath('message', 'Recovered answer');

        $this->assertSame(2, $attempts);
    }

    public function test_chatbot_does_not_retry_a_provider_timeout(): void
    {
        $this->configureAi();

        $attempts = 0;

        Http::fake(function () use (&$attempts) {
            $attempts++;

            throw new ConnectionException('cURL error 28: Operation timed out after 30001 milliseconds with 0 bytes received');
        });

        $this->postJson('/api/chatbot', ['question' => 'Hello'])
            ->assertOk()
            ->assertJsonPath('source', 'error')
            ->assertJsonPath('message', 'The assistant is temporarily unavailable. Please try again in a moment.');

        $this->assertSame(1, $attempts);
    }

    /**
     * Configure a fake AI provider for the duration of a test.
     *
     * @param  array<string, mixed>  $overrides
     */
    private function configureAi(array $overrides = []): void
    {
        config(array_merge([
            'chatbot.provider' => 'openai',
            'chatbot.api_key' => 'test-api-key',
            'chatbot.model' => 'test-model',
            'chatbot.base_url' => null,
            'chatbot.temperature' => 0.4,
            'chatbot.timeout' => 45,
            'chatbot.connect_timeout' => 10,
            'chatbot.reasoning_effort' => null,
        ], $overrides));
    }
}
