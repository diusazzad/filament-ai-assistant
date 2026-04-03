<?php

namespace App\Domains\AIAssistant\Actions;

use App\Domains\AIAssistant\Contracts\AgentInterface;
use App\Domains\AIAssistant\Contracts\ToolInterface;
use Illuminate\Support\Collection;
use OpenAI\Laravel\Facades\OpenAI;

class OpenAIAgent implements AgentInterface
{
    /** @var Collection<int, ToolInterface> */
    protected Collection $tools;

    protected array $messages = [];

    protected ?\App\Models\AIChat $chat = null;

    public function __construct(
        ?\App\Models\AIChat $chat = null,
        string $systemMessage = 'You are a helpful assistant for a Filament PHP dashboard.'
    ) {
        $this->tools = collect();
        $this->chat = $chat;

        if ($this->chat && !empty($this->chat->messages)) {
            $this->messages = $this->chat->messages;
        } else {
            $this->messages[] = [
                'role' => 'system',
                'content' => $systemMessage,
            ];
        }
    }

    public function addTool(ToolInterface $tool): self
    {
        $this->tools->push($tool);
        return $this;
    }

    public function ask(string $question): string
    {
        $this->messages[] = [
            'role' => 'user',
            'content' => $question,
        ];

        return $this->process();
    }

    protected function process(): string
    {
        $params = [
            'model' => config('openai.model', 'gpt-4o'),
            'messages' => $this->messages,
        ];

        if ($this->tools->isNotEmpty()) {
            $params['tools'] = $this->tools->map(fn($tool) => $tool->getDefinition())->toArray();
        }

        $response = OpenAI::chat()->create($params);
        $message = $response->choices[0]->message;

        if ($message->toolCalls) {
            foreach ($message->toolCalls as $toolCall) {
                $tool = $this->tools->firstWhere(fn($t) => $t->getName() === $toolCall->function->name);
                
                if ($tool) {
                    $result = $tool->handle(json_decode($toolCall->function->arguments, true));
                    
                    $this->messages[] = $message->toArray();
                    $this->messages[] = [
                        'role' => 'tool',
                        'tool_call_id' => $toolCall->id,
                        'name' => $tool->getName(),
                        'content' => json_encode($result),
                    ];
                }
            }
            
            return $this->process(); // Recursively process with tool results
        }

        $this->messages[] = [
            'role' => 'assistant',
            'content' => $message->content,
        ];

        $this->persist();

        return $message->content;
    }

    protected function persist(): void
    {
        if ($this->chat) {
            $this->chat->update(['messages' => $this->messages]);
        }
    }
}
