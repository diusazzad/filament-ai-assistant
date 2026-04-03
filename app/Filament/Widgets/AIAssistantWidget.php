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

    public function mount(): void
    {
        $chat = \App\Models\AIChat::firstOrCreate(['user_id' => auth()->id()], ['messages' => []]);
        $this->history = $chat->messages ?? [];
    }

    public function ask(): void
    {
        if (empty($this->question)) return;

        $this->isProcessing = true;
        
        $userQuestion = $this->question;
        
        // Load the chat again to ensure we have the latest
        $chat = \App\Models\AIChat::where('user_id', auth()->id())->first();
        
        $this->question = '';

        try {
            $agent = new OpenAIAgent($chat);
            $agent->addTool(new DatabaseExplorerTool());
            $agent->addTool(new UpdateUserStatusTool());
            
            $response = $agent->ask($userQuestion);
            
            $this->history = \App\Models\AIChat::where('user_id', auth()->id())->first()->messages;
        } catch (\Exception $e) {
            $this->history[] = ['role' => 'assistant', 'content' => 'Error: ' . $e->getMessage()];
        }

        $this->isProcessing = false;
    }

    public function clearHistory(): void
    {
        \App\Models\AIChat::where('user_id', auth()->id())->update(['messages' => []]);
        $this->history = [];
    }
}
