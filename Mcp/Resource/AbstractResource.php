<?php

namespace TheliaMcp\Mcp\Resource;

abstract class AbstractResource implements ResourceInterface
{
    public function getMimeType(): string
    {
        return 'application/json';
    }

    protected function formatContent(array $data): array
    {
        return [
            'uri' => $this->getUri(),
            'mimeType' => $this->getMimeType(),
            'text' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
        ];
    }
}
