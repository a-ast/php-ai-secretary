<?php

namespace App\Application;

use App\Domain\QueryTasks;
use NeuronAI\Agent;
use NeuronAI\SystemPrompt;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\Gemini\Gemini;
use NeuronAI\Tools\Tool;
use NeuronAI\Tools\ToolProperty;
use NeuronAI\Tools\PropertyType;

class TaskAgent extends Agent
{
    public function __construct(
        private readonly string $googleApiKey,
        private readonly string $googleModel,
        private readonly QueryTasks $queryTasks,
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
                "You help me manage and complete tasks efficiently.",
                "You can fetch tasks from Notion using available tools when you need up-to-date task data.",
            ],
            steps: [
                "When I ask about tasks, call the Notion tool get_notion_tasks to fetch the tasks.",
                "Summarize and propose the next concrete actions.",
            ],
        );
    }

    protected function tools(): array
    {
        return [
            Tool::make(
                'get_notion_tasks',
                'Fetch tasks from the Notion database and return them as JSON.'
            )
            // ->addProperty(new ToolProperty(
            //     name: 'status',
            //     type: PropertyType::STRING,
            //     description: 'Optional status filter, e.g. todo|in_progress|done.',
            //     required: false
            // ))
            // ->addProperty(new ToolProperty(
            //     name: 'max_results',
            //     type: PropertyType::INTEGER,
            //     description: 'Maximum number of tasks to return (default 20).',
            //     required: false
            // ))
            ->setCallable(function (): string {
                // Adapt these args to whatever your getTasks() supports.
                $tasks = $this->queryTasks->getTasks();

                // Ensure the model receives predictable structure:
                return json_encode([
                    'tasks' => $tasks,
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            }),
        ];
    }
}
