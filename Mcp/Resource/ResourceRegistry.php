<?php

namespace TheliaMcp\Mcp\Resource;

class ResourceRegistry
{
    /** @var ResourceInterface[] */
    private array $resources = [];

    public function register(ResourceInterface $resource): void
    {
        $this->resources[$resource->getUri()] = $resource;
    }

    public function get(string $uri): ?ResourceInterface
    {
        return $this->resources[$uri] ?? null;
    }

    public function has(string $uri): bool
    {
        return isset($this->resources[$uri]);
    }

    public function all(): array
    {
        return $this->resources;
    }

    public function listForMcp(): array
    {
        $list = [];
        foreach ($this->resources as $resource) {
            $list[] = [
                'uri' => $resource->getUri(),
                'name' => $resource->getName(),
                'description' => $resource->getDescription(),
                'mimeType' => $resource->getMimeType(),
            ];
        }
        return $list;
    }
}
