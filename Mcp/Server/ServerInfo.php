<?php

namespace TheliaMcp\Mcp\Server;

use TheliaMcp\TheliaMcp;

class ServerInfo
{
    public const NAME = 'thelia-mcp';
    public const VERSION = '1.0.0';

    public static function getInfo(): array
    {
        return [
            'name' => self::NAME,
            'version' => self::VERSION,
        ];
    }

    public static function getCapabilities(): array
    {
        return [
            'tools' => [
                'listChanged' => true,
            ],
            'resources' => [
                'subscribe' => false,
                'listChanged' => true,
            ],
        ];
    }

    public static function getProtocolVersion(): string
    {
        return TheliaMcp::MCP_PROTOCOL_VERSION;
    }
}
