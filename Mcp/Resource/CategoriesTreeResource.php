<?php

namespace TheliaMcp\Mcp\Resource;

use Thelia\Model\CategoryQuery;

class CategoriesTreeResource extends AbstractResource
{
    public function getUri(): string
    {
        return 'thelia://catalog/categories';
    }

    public function getName(): string
    {
        return 'Categories Tree';
    }

    public function getDescription(): string
    {
        return 'Complete hierarchical tree of all visible categories.';
    }

    public function read(): array
    {
        $tree = $this->buildTree(0, 'en_US');

        return $this->formatContent([
            'categories' => $tree,
            'total_count' => $this->countCategories($tree),
        ]);
    }

    private function buildTree(int $parentId, string $locale): array
    {
        $categories = CategoryQuery::create()
            ->filterByParent($parentId)
            ->filterByVisible(1)
            ->orderByPosition()
            ->find();

        $result = [];
        foreach ($categories as $category) {
            $category->setLocale($locale);
            $item = [
                'id' => $category->getId(),
                'title' => $category->getTitle(),
            ];

            $children = $this->buildTree($category->getId(), $locale);
            if (!empty($children)) {
                $item['children'] = $children;
            }

            $result[] = $item;
        }

        return $result;
    }

    private function countCategories(array $tree): int
    {
        $count = count($tree);
        foreach ($tree as $item) {
            if (isset($item['children'])) {
                $count += $this->countCategories($item['children']);
            }
        }
        return $count;
    }
}
