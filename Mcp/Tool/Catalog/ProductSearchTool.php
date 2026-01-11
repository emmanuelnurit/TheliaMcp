<?php

namespace TheliaMcp\Mcp\Tool\Catalog;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\ProductQuery;
use Thelia\Model\ProductPriceQuery;
use Thelia\Model\CurrencyQuery;
use Propel\Runtime\ActiveQuery\Criteria;

class ProductSearchTool extends AbstractTool
{
    public function getName(): string
    {
        return 'product_search';
    }

    public function getDescription(): string
    {
        return 'Search for products by title, reference, category, or brand. Returns a list of matching products with basic information.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'query' => [
                    'type' => 'string',
                    'description' => 'Search query (searches in title and reference)',
                ],
                'category_id' => [
                    'type' => 'integer',
                    'description' => 'Filter by category ID',
                ],
                'brand_id' => [
                    'type' => 'integer',
                    'description' => 'Filter by brand ID',
                ],
                'visible' => [
                    'type' => 'boolean',
                    'description' => 'Filter by visibility (default: all)',
                ],
                'limit' => [
                    'type' => 'integer',
                    'description' => 'Maximum number of results (default: 20, max: 100)',
                ],
                'offset' => [
                    'type' => 'integer',
                    'description' => 'Offset for pagination (default: 0)',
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

        $query = ProductQuery::create()
            ->joinWithI18n($locale);

        // Search query
        if (!empty($params['query'])) {
            $searchTerm = '%' . $params['query'] . '%';
            $query->filterByRef($searchTerm, Criteria::LIKE)
                ->_or()
                ->useProductI18nQuery()
                    ->filterByTitle($searchTerm, Criteria::LIKE)
                ->endUse();
        }

        // Category filter
        if (!empty($params['category_id'])) {
            $query->useProductCategoryQuery()
                ->filterByCategoryId((int)$params['category_id'])
            ->endUse();
        }

        // Brand filter
        if (!empty($params['brand_id'])) {
            $query->filterByBrandId((int)$params['brand_id']);
        }

        // Visibility filter
        if (isset($params['visible'])) {
            $query->filterByVisible((bool)$params['visible'] ? 1 : 0);
        }

        // Pagination
        $query = $this->paginate($query, $params);

        // Execute
        $products = $query->find();

        // Get default currency
        $defaultCurrency = CurrencyQuery::create()->findOneByByDefault(1);
        $currencyId = $defaultCurrency ? $defaultCurrency->getId() : 1;

        $results = [];
        foreach ($products as $product) {
            $product->setLocale($locale);
            $defaultPse = $product->getDefaultSaleElements();

            $price = null;
            $promoPrice = null;
            $isPromo = false;

            if ($defaultPse) {
                // Get price from ProductPrice table
                $productPrice = ProductPriceQuery::create()
                    ->filterByProductSaleElementsId($defaultPse->getId())
                    ->filterByCurrencyId($currencyId)
                    ->findOne();

                if ($productPrice) {
                    $price = $productPrice->getPrice();
                    $promoPrice = $productPrice->getPromoPrice();
                }
                $isPromo = (bool)$defaultPse->getPromo();
            }

            $results[] = [
                'id' => $product->getId(),
                'ref' => $product->getRef(),
                'title' => $product->getTitle(),
                'visible' => (bool)$product->getVisible(),
                'brand_id' => $product->getBrandId(),
                'default_price' => $price,
                'default_promo_price' => $promoPrice,
                'is_promo' => $isPromo,
            ];
        }

        return $this->success([
            'products' => $results,
            'count' => count($results),
        ]);
    }
}
