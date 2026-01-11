<?php

namespace TheliaMcp\Mcp\Protocol;

class Message
{
    public const JSONRPC_VERSION = '2.0';

    public static function request(string $method, array $params = [], $id = null): array
    {
        $message = [
            'jsonrpc' => self::JSONRPC_VERSION,
            'method' => $method,
        ];

        if (!empty($params)) {
            $message['params'] = $params;
        }

        if ($id !== null) {
            $message['id'] = $id;
        }

        return $message;
    }

    public static function response($result, $id): array
    {
        return [
            'jsonrpc' => self::JSONRPC_VERSION,
            'result' => $result,
            'id' => $id,
        ];
    }

    public static function error(int $code, string $message, $data = null, $id = null): array
    {
        $error = [
            'jsonrpc' => self::JSONRPC_VERSION,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
            'id' => $id,
        ];

        if ($data !== null) {
            $error['error']['data'] = $data;
        }

        return $error;
    }

    public static function notification(string $method, array $params = []): array
    {
        $message = [
            'jsonrpc' => self::JSONRPC_VERSION,
            'method' => $method,
        ];

        if (!empty($params)) {
            $message['params'] = $params;
        }

        return $message;
    }
}
