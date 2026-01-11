<?php

namespace TheliaMcp\Mcp\Resource;

interface ResourceInterface
{
    public function getUri(): string;

    public function getName(): string;

    public function getDescription(): string;

    public function getMimeType(): string;

    public function read(): array;
}
