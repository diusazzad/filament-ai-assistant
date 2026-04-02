<?php

namespace App\Domains\AIAssistant\Tools;

use App\Domains\AIAssistant\Contracts\ToolInterface;

abstract class BaseTool implements ToolInterface
{
    abstract public function getName(): string;
    
    abstract public function getDescription(): string;
    
    abstract public function getParameters(): array;

    public function getDefinition(): array
    {
        return [
            'type' => 'function',
            'function' => [
                'name' => $this->getName(),
                'description' => $this->getDescription(),
                'parameters' => [
                    'type' => 'object',
                    'properties' => $this->getParameters(),
                    'required' => array_keys($this->getParameters()),
                ],
            ],
        ];
    }
}
