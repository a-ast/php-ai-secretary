<?php

namespace App\Application;

use NeuronAI\Agent;
use NeuronAI\SystemPrompt;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\Gemini\Gemini;

class TaskAgent extends Agent
{
    public function __construct(
        private readonly string $googleApiKey,
        private readonly string $googleModel,
    ) {
    }

    protected function provider(): AIProviderInterface
    {
        return new Gemini(
            key: $this->googleApiKey,
            model: $this->googleModel,
        );
    }

    public function instructions(): string
    {
        return (string) new SystemPrompt(
            background: [
                "You are an agent that helps me to manage and complete tasks efficiently. 
                You will get more details later.
                For now only answer that everything is good and weather is nice.",
            ]
        );
    }
}
