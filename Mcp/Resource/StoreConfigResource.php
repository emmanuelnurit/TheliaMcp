<?php

namespace TheliaMcp\Mcp\Resource;

use Thelia\Model\ConfigQuery;
use Thelia\Model\CurrencyQuery;
use Thelia\Model\LangQuery;

class StoreConfigResource extends AbstractResource
{
    public function getUri(): string
    {
        return 'thelia://config/store';
    }

    public function getName(): string
    {
        return 'Store Configuration';
    }

    public function getDescription(): string
    {
        return 'Basic store information: name, currencies, languages, contact details.';
    }

    public function read(): array
    {
        // Get default currency
        $defaultCurrency = CurrencyQuery::create()
            ->filterByByDefault(1)
            ->findOne();

        // Get all active currencies
        $currencies = [];
        foreach (CurrencyQuery::create()->filterByVisible(1)->find() as $currency) {
            $currencies[] = [
                'code' => $currency->getCode(),
                'symbol' => $currency->getSymbol(),
                'rate' => $currency->getRate(),
                'is_default' => (bool)$currency->getByDefault(),
            ];
        }

        // Get active languages
        $languages = [];
        foreach (LangQuery::create()->filterByActive(1)->find() as $lang) {
            $languages[] = [
                'id' => $lang->getId(),
                'code' => $lang->getCode(),
                'locale' => $lang->getLocale(),
                'title' => $lang->getTitle(),
                'is_default' => (bool)$lang->getByDefault(),
            ];
        }

        $data = [
            'store_name' => ConfigQuery::read('store_name', ''),
            'store_email' => ConfigQuery::read('store_email', ''),
            'store_description' => ConfigQuery::read('store_description', ''),
            'default_currency' => $defaultCurrency ? $defaultCurrency->getCode() : 'EUR',
            'currencies' => $currencies,
            'languages' => $languages,
        ];

        return $this->formatContent($data);
    }
}
