<?php

namespace TheliaMcp\Mcp\Tool\Catalog;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\BrandQuery;
use Thelia\Model\ProductQuery;

class BrandGetTool extends AbstractTool
{
    public function getName(): string
    {
        return 'brand_get';
    }

    public function getDescription(): string
    {
        return 'Get detailed information about a specific brand.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'brand_id' => [
                    'type' => 'integer',
                    'description' => 'The brand ID',
                ],
                'locale' => [
                    'type' => 'string',
                    'description' => 'Locale for translations (default: en_US)',
                ],
            ],
            'required' => ['brand_id'],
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
        if ($error = $this->validateRequired($params, ['brand_id'])) {
            return $error;
        }

        $locale = $this->getLocale($params);

        $brand = BrandQuery::create()
            ->filterById((int)$params['brand_id'])
            ->findOne();

        if ($brand === null) {
            return $this->error('Brand not found', 'NOT_FOUND');
        }

        $brand->setLocale($locale);

        // Count products
        $productCount = ProductQuery::create()
            ->filterByBrandId($brand->getId())
            ->count();

        return $this->success([
            'brand' => [
                'id' => $brand->getId(),
                'title' => $brand->getTitle(),
                'description' => $brand->getDescription(),
                'chapo' => $brand->getChapo(),
                'postscriptum' => $brand->getPostscriptum(),
                'visible' => (bool)$brand->getVisible(),
                'position' => $brand->getPosition(),
                'logo_image' => $brand->getLogoImageId(),
                'product_count' => $productCount,
                'created_at' => $brand->getCreatedAt()?->format('c'),
                'updated_at' => $brand->getUpdatedAt()?->format('c'),
            ],
        ]);
    }
}
