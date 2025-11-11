<?php

namespace App\Services\NPC\Actions;

interface Action
{
    public function execute(array $data);
    public function getIdentifier(): string;
    public function getDescription(): string;
    public function getInputDefinitionAsArray(): array;
}
