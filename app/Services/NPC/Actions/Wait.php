<?php

namespace App\Services\NPC\Actions;

class Wait implements Action
{
    public function execute(array $data)
    {
        $reason = $data['reason'] ?? 'No specific reason provided';

        return [
            'success' => true,
            'message' => 'Waiting for next tick',
            'reason' => $reason,
        ];
    }

    public function getInputDefinitionAsArray(): array
    {
        return [
            'reason' => 'Optional explanation for why the NPC is waiting',
        ];
    }

    public function getIdentifier(): string
    {
        return 'wait';
    }

    public function getDescription(): string
    {
        return 'Wait and observe without taking any action. Use this when you need more information, are waiting for conditions to improve, or want to analyze the situation before acting.';
    }
}
