<?php

namespace TheliaMcp\Mcp\Protocol;

class McpError
{
    // JSON-RPC standard errors
    public const PARSE_ERROR = -32700;
    public const INVALID_REQUEST = -32600;
    public const METHOD_NOT_FOUND = -32601;
    public const INVALID_PARAMS = -32602;
    public const INTERNAL_ERROR = -32603;

    // MCP specific errors
    public const TOOL_NOT_FOUND = -32001;
    public const RESOURCE_NOT_FOUND = -32002;
    public const AUTHENTICATION_REQUIRED = -32003;
    public const PERMISSION_DENIED = -32004;
    public const RATE_LIMITED = -32005;

    public static function getMessages(): array
    {
        return [
            self::PARSE_ERROR => 'Parse error',
            self::INVALID_REQUEST => 'Invalid request',
            self::METHOD_NOT_FOUND => 'Method not found',
            self::INVALID_PARAMS => 'Invalid params',
            self::INTERNAL_ERROR => 'Internal error',
            self::TOOL_NOT_FOUND => 'Tool not found',
            self::RESOURCE_NOT_FOUND => 'Resource not found',
            self::AUTHENTICATION_REQUIRED => 'Authentication required',
            self::PERMISSION_DENIED => 'Permission denied',
            self::RATE_LIMITED => 'Rate limit exceeded',
        ];
    }

    public static function getMessage(int $code): string
    {
        return self::getMessages()[$code] ?? 'Unknown error';
    }
}
