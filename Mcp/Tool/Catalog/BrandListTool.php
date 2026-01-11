<?php

namespace TheliaMcp\Mcp\Tool\Catalog;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\BrandQuery;

class BrandListTool extends AbstractTool
{
    public function getName(): string
    {
        return 'brand_list';
    }

    public function getDescription(): string
    {
        return 'List all brands with optional visibility filter.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'visible' => [
                    'type' => 'boolean',
                    'description' => 'Filter by visibility',
                ],
                'limit' => [
                    'type' => 'integer',
                    'description' => 'Maximum number of results (default: 50)',
                ],
                'locale' => [
                    'type' => 'string',
                    'description' => 'Locale for translations (default: en_US)',
                ],
            ],
        ];
    }

    public function getAccessLevel(): AccessLevel
    {
        return AccessLevel::READ;
    }

    public function getDomain(): Domain
    {
        return Domain::CATALOG;
    }

    public function execute(array $params): array
    {
        $locale = $this->getLocale($params);
        $limit = min((int)($params['limit'] ?? 50), 100);

        $query = BrandQuery::create()
            ->orderByPosition()
            ->limit($limit);

        if (isset($params['visible'])) {
            $query->filterByVisible((bool)$params['visible'] ? 1 : 0);
        }

        $brands = [];
        foreach ($query->find() as $brand) {
            $brand->setLocale($locale);
            $brands[] = [
                'id' => $brand->getId(),
                'title' => $brand->getTitle(),
                'visible' => (bool)$brand->getVisible(),
                'position' => $brand->getPosition(),
            ];
        }

        return $this->success([
            'brands' => $brands,
            'count' => count($brands),
        ]);
    }
}
