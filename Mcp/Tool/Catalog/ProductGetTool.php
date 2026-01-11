<?php

namespace TheliaMcp\Mcp\Tool\Catalog;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\ProductQuery;
use Thelia\Model\ProductPriceQuery;
use Thelia\Model\CurrencyQuery;

class ProductGetTool extends AbstractTool
{
    public function getName(): string
    {
        return 'product_get';
    }

    public function getDescription(): string
    {
        return 'Get detailed information about a specific product including all variants, prices, stock, attributes, and features.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'product_id' => [
                    'type' => 'integer',
                    'description' => 'The product ID',
                ],
                'locale' => [
                    'type' => 'string',
                    'description' => 'Locale for translations (default: en_US)',
                ],
            ],
            'required' => ['product_id'],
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
        if ($error = $this->validateRequired($params, ['product_id'])) {
            return $error;
        }

        $locale = $this->getLocale($params);

        $product = ProductQuery::create()
            ->filterById((int)$params['product_id'])
            ->findOne();

        if ($product === null) {
            return $this->error('Product not found', 'NOT_FOUND');
        }

        $product->setLocale($locale);

        // Get categories
        $categories = [];
        foreach ($product->getProductCategories() as $pc) {
            $category = $pc->getCategory();
            $category->setLocale($locale);
            $categories[] = [
                'id' => $category->getId(),
                'title' => $category->getTitle(),
                'is_default' => (bool)$pc->getDefaultCategory(),
            ];
        }

        // Get default currency
        $defaultCurrency = CurrencyQuery::create()->findOneByByDefault(1);
        $currencyId = $defaultCurrency ? $defaultCurrency->getId() : 1;

        // Get product sale elements (variants)
        $variants = [];
        foreach ($product->getProductSaleElementss() as $pse) {
            $attributeCombination = [];
            foreach ($pse->getAttributeCombinations() as $ac) {
                $attribute = $ac->getAttribute();
                $attributeAv = $ac->getAttributeAv();
                $attribute->setLocale($locale);
                $attributeAv->setLocale($locale);

                $attributeCombination[] = [
                    'attribute' => $attribute->getTitle(),
                    'value' => $attributeAv->getTitle(),
                ];
            }

            // Get price from ProductPrice table
            $price = null;
            $promoPrice = null;
            $productPrice = ProductPriceQuery::create()
                ->filterByProductSaleElementsId($pse->getId())
                ->filterByCurrencyId($currencyId)
                ->findOne();

            if ($productPrice) {
                $price = $productPrice->getPrice();
                $promoPrice = $productPrice->getPromoPrice();
            }

            $variants[] = [
                'id' => $pse->getId(),
                'ref' => $pse->getRef(),
                'ean' => $pse->getEanCode(),
                'quantity' => $pse->getQuantity(),
                'price' => $price,
                'promo_price' => $promoPrice,
                'is_promo' => (bool)$pse->getPromo(),
                'is_new' => (bool)$pse->getNewness(),
                'weight' => $pse->getWeight(),
                'is_default' => (bool)$pse->getIsDefault(),
                'attributes' => $attributeCombination,
            ];
        }

        // Get features
        $features = [];
        foreach ($product->getFeatureProducts() as $fp) {
            $feature = $fp->getFeature();
            $featureAv = $fp->getFeatureAv();
            $feature->setLocale($locale);

            $featureValue = $fp->getFreeTextValue();
            if ($featureAv) {
                $featureAv->setLocale($locale);
                $featureValue = $featureAv->getTitle();
            }

            $features[] = [
                'feature' => $feature->getTitle(),
                'value' => $featureValue,
            ];
        }

        // Get images
        $images = [];
        foreach ($product->getProductImages() as $image) {
            $images[] = [
                'id' => $image->getId(),
                'file' => $image->getFile(),
                'position' => $image->getPosition(),
            ];
        }

        return $this->success([
            'product' => [
                'id' => $product->getId(),
                'ref' => $product->getRef(),
                'title' => $product->getTitle(),
                'description' => $product->getDescription(),
                'chapo' => $product->getChapo(),
                'postscriptum' => $product->getPostscriptum(),
                'visible' => (bool)$product->getVisible(),
                'virtual' => (bool)$product->getVirtual(),
                'brand_id' => $product->getBrandId(),
                'categories' => $categories,
                'variants' => $variants,
                'features' => $features,
                'images' => $images,
                'created_at' => $product->getCreatedAt()?->format('c'),
                'updated_at' => $product->getUpdatedAt()?->format('c'),
            ],
        ]);
    }
}
