<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Chat Assistant
    |--------------------------------------------------------------------------
    |
    | Provider-agnostic configuration for the conversational chatbot. When no
    | API key is configured the backend answers in development mode so the full
    | frontend/backend flow can be tested without credentials.
    |
    */

    'provider' => env('AI_PROVIDER', 'none'),

    'api_key' => env('AI_API_KEY'),

    'model' => env('AI_MODEL', 'gpt-4o-mini'),

    'base_url' => env('AI_BASE_URL'),

    'temperature' => env('AI_TEMPERATURE', 0.4),

    // Generation can take well over 20 seconds for reasoning-capable models
    // answering from a large knowledge base, so the read timeout must be
    // generous; otherwise valid answers are aborted and look like an outage.
    // Keep it below the PHP max_execution_time of your host: the service raises
    // that limit to this value plus a small buffer before calling the provider.
    'timeout' => (int) env('AI_TIMEOUT', 30),

    'connect_timeout' => (int) env('AI_CONNECT_TIMEOUT', 10),

    // Optional reasoning budget ('low', 'medium' or 'high') for providers that
    // support it. Lower settings cut latency for chat-sized answers. Left empty
    // the parameter is not sent at all, keeping provider defaults.
    'reasoning_effort' => env('AI_REASONING_EFFORT'),

];
