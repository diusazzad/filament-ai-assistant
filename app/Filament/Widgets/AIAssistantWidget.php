<?php

namespace App\Filament\Widgets;

use App\Domains\AIAssistant\Actions\OpenAIAgent;
use App\Domains\AIAssistant\Tools\DatabaseExplorerTool;
use Filament\Widgets\Widget;
use Livewire\Attributes\Locked;

class AIAssistantWidget extends Widget
{
    protected static string $view = 'filament.widgets.ai-assistant-widget';

    protected static ?int $sort = -10;

    protected static bool $isLazy = false;

    public string $question = '';

    /** @var array<int, array{role: string, content: string}> */
    public array $history = [];

    #[Locked]
    public bool $isProcessing = false;

    public function ask(): void
    {
        if (empty($this->question)) return;

        $this->isProcessing = true;
        
        $userQuestion = $this->question;
        $this->history[] = ['role' => 'user', 'content' => $userQuestion];
        $this->question = '';

        try {
            $agent = new OpenAIAgent();
            $agent->addTool(new DatabaseExplorerTool());
            
            $response = $agent->ask($userQuestion);
            
            $this->history[] = ['role' => 'assistant', 'content' => $response];
        } catch (\Exception $e) {
            $this->history[] = ['role' => 'assistant', 'content' => 'Error: ' . $e->getMessage()];
        }

        $this->isProcessing = false;
    }

    public function clearHistory(): void
    {
        $this->history = [];
    }
}
