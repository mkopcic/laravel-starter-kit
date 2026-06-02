<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Stringable;

class AssistantAgent implements Agent, Conversational
{
    use Promptable;

    /** @param Message[] $messages */
    public function __construct(private array $messages = []) {}

    public function instructions(): Stringable|string
    {
        return 'You are a helpful assistant for '.config('app.name').'. '
            .'Be concise, friendly, and accurate. '
            .'If you do not know something, say so.';
    }

    public function messages(): iterable
    {
        return $this->messages;
    }
}
