<?php

namespace App\Domains\AIAssistant\Contracts;

interface AgentInterface
{
    public function ask(string $question): string;
    
    public function addTool(ToolInterface $tool): self;
}
