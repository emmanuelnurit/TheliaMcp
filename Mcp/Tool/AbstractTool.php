<?php

namespace TheliaMcp\Mcp\Tool;

use Propel\Runtime\ActiveQuery\ModelCriteria;

abstract class AbstractTool implements ToolInterface
{
    protected function success(array $data, string $message = null): array
    {
        $result = [
            'success' => true,
            'data' => $data,
        ];

        if ($message !== null) {
            $result['message'] = $message;
        }

        return $result;
    }

    protected function error(string $message, string $code = 'ERROR'): array
    {
        return [
            'success' => false,
            'error' => [
                'code' => $code,
                'message' => $message,
            ],
        ];
    }

    protected function validateRequired(array $params, array $required): ?array
    {
        $missing = [];
        foreach ($required as $field) {
            if (!isset($params[$field]) || $params[$field] === '') {
                $missing[] = $field;
            }
        }

        if (!empty($missing)) {
            return $this->error(
                'Missing required parameters: ' . implode(', ', $missing),
                'MISSING_PARAMS'
            );
        }

        return null;
    }

    protected function paginate(ModelCriteria $query, array $params): ModelCriteria
    {
        $limit = min((int)($params['limit'] ?? 20), 100);
        $offset = (int)($params['offset'] ?? 0);

        return $query->limit($limit)->offset($offset);
    }

    protected function getLocale(array $params): string
    {
        return $params['locale'] ?? 'en_US';
    }
}
