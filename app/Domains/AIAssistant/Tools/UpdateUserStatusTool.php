<?php

namespace App\Domains\AIAssistant\Tools;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class UpdateUserStatusTool extends BaseTool
{
    public function getName(): string
    {
        return 'update_user_status';
    }

    public function getDescription(): string
    {
        return 'Update a user status or basic information. Use this when the user asks to "change", "set", or "update" someone.';
    }

    public function getParameters(): array
    {
        return [
            'email' => [
                'type' => 'string',
                'description' => 'The email address of the user to update.',
            ],
            'field' => [
                'type' => 'string',
                'enum' => ['name', 'email'],
                'description' => 'The field to update.',
            ],
            'value' => [
                'type' => 'string',
                'description' => 'The new value for the field.',
            ],
        ];
    }

    public function handle(array $arguments): mixed
    {
        $email = $arguments['email'];
        $field = $arguments['field'];
        $value = $arguments['value'];

        $user = User::where('email', $email)->first();

        if (!$user) {
            return ['error' => "User with email '{$email}' not found."];
        }

        // Safety: Log the action
        Log::info("AI Assistant updating user {$user->id}: {$field} -> {$value}");

        $user->update([$field => $value]);

        return [
            'success' => true,
            'message' => "User '{$email}' updated successfully.",
            'updated_user' => $user->only(['id', 'name', 'email']),
        ];
    }
}
