<?php

namespace TheliaMcp\Mcp\Tool\Catalog;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\CategoryQuery;

class CategoryListTool extends AbstractTool
{
    public function getName(): string
    {
        return 'category_list';
    }

    public function getDescription(): string
    {
        return 'List categories with optional parent filter. Can return flat list or hierarchical tree.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'parent_id' => [
                    'type' => 'integer',
                    'description' => 'Filter by parent category ID (0 for root categories)',
                ],
                'visible' => [
                    'type' => 'boolean',
                    'description' => 'Filter by visibility',
                ],
                'depth' => [
                    'type' => 'integer',
                    'description' => 'Maximum depth for tree (1 = direct children only)',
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
        $parentId = $params['parent_id'] ?? 0;
        $depth = $params['depth'] ?? 99;

        $categories = $this->getCategories($parentId, $locale, $params['visible'] ?? null, $depth);

        return $this->success([
            'categories' => $categories,
            'count' => $this->countCategories($categories),
        ]);
    }

    private function getCategories(int $parentId, string $locale, ?bool $visible, int $depth, int $currentDepth = 0): array
    {
        if ($currentDepth >= $depth) {
            return [];
        }

        $query = CategoryQuery::create()
            ->filterByParent($parentId)
            ->orderByPosition();

        if ($visible !== null) {
            $query->filterByVisible($visible ? 1 : 0);
        }

        $results = [];
        foreach ($query->find() as $category) {
            $category->setLocale($locale);

            $item = [
                'id' => $category->getId(),
                'title' => $category->getTitle(),
                'visible' => (bool)$category->getVisible(),
                'position' => $category->getPosition(),
            ];

            $children = $this->getCategories($category->getId(), $locale, $visible, $depth, $currentDepth + 1);
            if (!empty($children)) {
                $item['children'] = $children;
            }

            $results[] = $item;
        }

        return $results;
    }

    private function countCategories(array $categories): int
    {
        $count = count($categories);
        foreach ($categories as $cat) {
            if (isset($cat['children'])) {
                $count += $this->countCategories($cat['children']);
            }
        }
        return $count;
    }
}
