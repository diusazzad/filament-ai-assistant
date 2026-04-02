<?php

namespace App\Domains\AIAssistant\Contracts;

interface ToolInterface
{
    public function getName(): string;
    
    public function getDescription(): string;
    
    public function getDefinition(): array;
    
    public function handle(array $arguments): mixed;
}
