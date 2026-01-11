<?php

namespace TheliaMcp\Mcp\Server;

use TheliaMcp\Mcp\Protocol\Message;
use TheliaMcp\Mcp\Protocol\McpError;
use TheliaMcp\Mcp\Protocol\JsonRpc;
use TheliaMcp\Mcp\Tool\ToolRegistry;
use TheliaMcp\Mcp\Resource\ResourceRegistry;

class McpServer
{
    private ToolRegistry $toolRegistry;
    private ResourceRegistry $resourceRegistry;
    private bool $initialized = false;

    public function __construct(
        ToolRegistry $toolRegistry,
        ResourceRegistry $resourceRegistry
    ) {
        $this->toolRegistry = $toolRegistry;
        $this->resourceRegistry = $resourceRegistry;
    }

    public function handleMessage(string $json): ?string
    {
        try {
            $message = JsonRpc::parse($json);

            if (!JsonRpc::validate($message)) {
                return JsonRpc::encode(
                    Message::error(McpError::INVALID_REQUEST, 'Invalid JSON-RPC message')
                );
            }

            $response = $this->dispatch($message);

            if ($response === null) {
                return null; // Notification, no response
            }

            return JsonRpc::encode($response);

        } catch (\InvalidArgumentException $e) {
            return JsonRpc::encode(
                Message::error(McpError::PARSE_ERROR, $e->getMessage())
            );
        } catch (\Exception $e) {
            return JsonRpc::encode(
                Message::error(McpError::INTERNAL_ERROR, $e->getMessage())
            );
        }
    }

    private function dispatch(array $message): ?array
    {
        $method = $message['method'];
        $params = $message['params'] ?? [];
        $id = $message['id'] ?? null;

        $result = match($method) {
            'initialize' => $this->handleInitialize($params),
            'initialized' => $this->handleInitialized(),
            'tools/list' => $this->handleToolsList(),
            'tools/call' => $this->handleToolsCall($params),
            'resources/list' => $this->handleResourcesList(),
            'resources/read' => $this->handleResourcesRead($params),
            'ping' => $this->handlePing(),
            default => throw new \RuntimeException("Unknown method: $method"),
        };

        // Notifications don't get responses
        if ($id === null) {
            return null;
        }

        if (isset($result['error'])) {
            return Message::error(
                $result['error']['code'],
                $result['error']['message'],
                $result['error']['data'] ?? null,
                $id
            );
        }

        return Message::response($result, $id);
    }

    private function handleInitialize(array $params): array
    {
        $this->initialized = true;

        return [
            'protocolVersion' => ServerInfo::getProtocolVersion(),
            'capabilities' => ServerInfo::getCapabilities(),
            'serverInfo' => ServerInfo::getInfo(),
        ];
    }

    private function handleInitialized(): ?array
    {
        return null; // Notification
    }

    private function handleToolsList(): array
    {
        return [
            'tools' => $this->toolRegistry->listForMcp(),
        ];
    }

    private function handleToolsCall(array $params): array
    {
        $name = $params['name'] ?? null;
        $arguments = $params['arguments'] ?? [];

        if ($name === null) {
            return [
                'error' => [
                    'code' => McpError::INVALID_PARAMS,
                    'message' => 'Tool name is required',
                ],
            ];
        }

        $tool = $this->toolRegistry->get($name);

        if ($tool === null) {
            return [
                'error' => [
                    'code' => McpError::TOOL_NOT_FOUND,
                    'message' => "Tool not found: $name",
                ],
            ];
        }

        try {
            $result = $tool->execute($arguments);

            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                    ],
                ],
                'isError' => !($result['success'] ?? true),
            ];
        } catch (\Exception $e) {
            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => json_encode([
                            'success' => false,
                            'error' => $e->getMessage(),
                        ]),
                    ],
                ],
                'isError' => true,
            ];
        }
    }

    private function handleResourcesList(): array
    {
        return [
            'resources' => $this->resourceRegistry->listForMcp(),
        ];
    }

    private function handleResourcesRead(array $params): array
    {
        $uri = $params['uri'] ?? null;

        if ($uri === null) {
            return [
                'error' => [
                    'code' => McpError::INVALID_PARAMS,
                    'message' => 'Resource URI is required',
                ],
            ];
        }

        $resource = $this->resourceRegistry->get($uri);

        if ($resource === null) {
            return [
                'error' => [
                    'code' => McpError::RESOURCE_NOT_FOUND,
                    'message' => "Resource not found: $uri",
                ],
            ];
        }

        try {
            return [
                'contents' => [$resource->read()],
            ];
        } catch (\Exception $e) {
            return [
                'error' => [
                    'code' => McpError::INTERNAL_ERROR,
                    'message' => $e->getMessage(),
                ],
            ];
        }
    }

    private function handlePing(): array
    {
        return [];
    }
}
