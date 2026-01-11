<?php

namespace TheliaMcp\Mcp\Protocol;

class JsonRpc
{
    public static function parse(string $json): array
    {
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \InvalidArgumentException('Invalid JSON: ' . json_last_error_msg());
        }

        return $data;
    }

    public static function encode(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function validate(array $message): bool
    {
        if (!isset($message['jsonrpc']) || $message['jsonrpc'] !== '2.0') {
            return false;
        }

        if (!isset($message['method']) || !is_string($message['method'])) {
            return false;
        }

        return true;
    }

    public static function isRequest(array $message): bool
    {
        return isset($message['id']);
    }

    public static function isNotification(array $message): bool
    {
        return !isset($message['id']);
    }
}
