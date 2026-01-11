<?php

namespace TheliaMcp\Mcp\Tool;

interface ToolInterface
{
    public function getName(): string;

    public function getDescription(): string;

    public function getInputSchema(): array;

    public function getAccessLevel(): AccessLevel;

    public function getDomain(): Domain;

    public function execute(array $params): array;
}
