<?php

namespace App\Livewire;

use App\Ai\Agents\AssistantAgent;
use Laravel\Ai\Facades\Ai;
use Laravel\Ai\Messages\Message;
use Livewire\Attributes\Validate;
use Livewire\Component;

class AiChat extends Component
{
    #[Validate('required|string|max:1000')]
    public string $input = '';

    public array $messages = [];

    public bool $thinking = false;

    public function send(): void
    {
        $this->validate();

        $userMessage = $this->input;
        $this->input = '';

        $this->messages[] = ['role' => 'user', 'content' => $userMessage];

        $history = collect($this->messages)
            ->map(fn ($m) => Message::{$m['role']}($m['content']))
            ->all();

        $agent = new AssistantAgent($history);

        $response = Ai::agent($agent)->ask($userMessage);

        $this->messages[] = ['role' => 'assistant', 'content' => $response];
    }

    public function clearChat(): void
    {
        $this->messages = [];
    }

    public function render()
    {
        return view('livewire.ai-chat');
    }
}
