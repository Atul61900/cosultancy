<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class ChatbotMessageRequest extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'max:1000'],
            'conversation_history' => ['nullable', 'array', 'max:12'],
            'conversation_history.*' => ['array', 'max:12'],
            'conversation_history.*.role' => ['required', 'string', 'in:user,assistant'],
            'conversation_history.*.content' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * Get the validated data.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        $data = parent::validated();

        if (isset($data['conversation_history']) && is_array($data['conversation_history'])) {
            $data['conversation_history'] = $this->normaliseHistory($data['conversation_history']);
        }

        $data['question'] = $this->string('question')->toString();

        return $data;
    }

    /**
     * Keep only the latest turns and drop anything that is not a valid
     * conversation step.
     *
     * @param  array<mixed>  $turns
     * @return array<int, array{role: string, content: string}>
     */
    private function normaliseHistory(array $turns): array
    {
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
