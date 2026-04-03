<?php

namespace Tests\Feature\Domains\AIAssistant;

use App\Domains\AIAssistant\Actions\OpenAIAgent;
use App\Domains\AIAssistant\Tools\DatabaseExplorerTool;
use App\Models\AIChat;
use App\Models\User;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Chat\CreateResponse;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OpenAIAgentTest extends TestCase
{
    use RefreshDatabase;
    public function test_agent_can_ask_and_persist_chat()
    {
        $user = User::factory()->create();
        $chat = AIChat::create(['user_id' => $user->id, 'messages' => []]);

        OpenAI::fake([
            CreateResponse::fake([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Hello! I am your assistant.',
                        ],
                    ],
                ],
            ]),
        ]);

        $agent = new OpenAIAgent($chat);
        $response = $agent->ask('Hello');

        $this->assertEquals('Hello! I am your assistant.', $response);
        
        $chat->refresh();
        $messages = $chat->messages;
        $this->assertCount(3, $messages); // System, User, Assistant
        $this->assertEquals('assistant', end($messages)['role']);
    }

    public function test_agent_can_handle_tool_calls()
    {
        $user = User::factory()->create();
        $chat = AIChat::create(['user_id' => $user->id, 'messages' => []]);

        OpenAI::fake([
            // First response: Tool Call
            CreateResponse::fake([
                'choices' => [
                    [
                        'message' => [
                            'tool_calls' => [
                                [
                                    'id' => 'call_123',
                                    'type' => 'function',
                                    'function' => [
                                        'name' => 'explore_database',
                                        'arguments' => json_encode(['table_name' => 'users']),
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ]),
            // Second response: Assistant answer after tool result
            CreateResponse::fake([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'The users table has 1 record.',
                        ],
                    ],
                ],
            ]),
        ]);

        $agent = new OpenAIAgent($chat);
        $agent->addTool(new DatabaseExplorerTool());
        
        $response = $agent->ask('Tell me about the users table');

        $this->assertEquals('The users table has 1 record.', $response);
        
        $chat->refresh();
        $messages = $chat->messages;
        $this->assertEquals('tool', $messages[3]['role']);
        $this->assertEquals('assistant', end($messages)['role']);
    }
}
