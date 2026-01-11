<?php

namespace TheliaMcp\Mcp\Server;

interface TransportInterface
{
    public function start(McpServer $server): void;

    public function stop(): void;

    public function send(string $message): void;
}
