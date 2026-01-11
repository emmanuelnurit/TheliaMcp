<?php

namespace TheliaMcp\Mcp\Tool\Catalog;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\CategoryQuery;

class CategoryGetTool extends AbstractTool
{
    public function getName(): string
    {
        return 'category_get';
    }

    public function getDescription(): string
    {
        return 'Get detailed information about a specific category including description and product count.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'category_id' => [
                    'type' => 'integer',
                    'description' => 'The category ID',
                ],
                'locale' => [
                    'type' => 'string',
                    'description' => 'Locale for translations (default: en_US)',
                ],
            ],
            'required' => ['category_id'],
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
        if ($error = $this->validateRequired($params, ['category_id'])) {
            return $error;
        }

        $locale = $this->getLocale($params);

        $category = CategoryQuery::create()
            ->filterById((int)$params['category_id'])
            ->findOne();

        if ($category === null) {
            return $this->error('Category not found', 'NOT_FOUND');
        }

        $category->setLocale($locale);

        // Count products
        $productCount = $category->countProductCategories();

        // Get parent path
        $path = [];
        $parent = $category->getParent() > 0 ? CategoryQuery::create()->findPk($category->getParent()) : null;
        while ($parent !== null) {
            $parent->setLocale($locale);
            array_unshift($path, [
                'id' => $parent->getId(),
                'title' => $parent->getTitle(),
            ]);
            $parent = $parent->getParent() > 0 ? CategoryQuery::create()->findPk($parent->getParent()) : null;
        }

        return $this->success([
            'category' => [
                'id' => $category->getId(),
                'title' => $category->getTitle(),
                'description' => $category->getDescription(),
                'chapo' => $category->getChapo(),
                'postscriptum' => $category->getPostscriptum(),
                'visible' => (bool)$category->getVisible(),
                'position' => $category->getPosition(),
                'parent_id' => $category->getParent(),
                'path' => $path,
                'product_count' => $productCount,
                'created_at' => $category->getCreatedAt()?->format('c'),
                'updated_at' => $category->getUpdatedAt()?->format('c'),
            ],
        ]);
    }
}
