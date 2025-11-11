<?php

namespace App\Services\NPC;

class LLMActionResponse
{
    private string $action;
    private array $parameters;
    private ?string $reasoning;

    public function __construct(array $data)
    {
        $this->action = $data['action'] ?? '';
        $this->parameters = $data['parameters'] ?? [];
        $this->reasoning = $data['reasoning'] ?? null;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function getReasoning(): ?string
    {
        return $this->reasoning;
    }

    public function isValid(): bool
    {
        return !empty($this->action);
    }
}
