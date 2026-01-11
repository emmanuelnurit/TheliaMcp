<?php

namespace TheliaMcp\Mcp\Tool;

class ToolRegistry
{
    /** @var ToolInterface[] */
    private array $tools = [];

    public function register(ToolInterface $tool): void
    {
        $this->tools[$tool->getName()] = $tool;
    }

    public function get(string $name): ?ToolInterface
    {
        return $this->tools[$name] ?? null;
    }

    public function has(string $name): bool
    {
        return isset($this->tools[$name]);
    }

    public function all(): array
    {
        return $this->tools;
    }

    public function getByDomain(Domain $domain): array
    {
        return array_filter($this->tools, fn($tool) => $tool->getDomain() === $domain);
    }

    public function getByAccessLevel(AccessLevel $level): array
    {
        return array_filter($this->tools, fn($tool) => $tool->getAccessLevel() === $level);
    }

    public function listForMcp(): array
    {
        $list = [];
        foreach ($this->tools as $tool) {
            $list[] = [
                'name' => $tool->getName(),
                'description' => $tool->getDescription(),
                'inputSchema' => $tool->getInputSchema(),
            ];
        }
        return $list;
    }
}
