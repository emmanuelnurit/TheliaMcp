<?php

namespace TheliaMcp\Mcp\Tool\Commerce;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\OrderQuery;

class OrderGetTool extends AbstractTool
{
    public function getName(): string
    {
        return 'order_get';
    }

    public function getDescription(): string
    {
        return 'Get detailed information about a specific order including all items and addresses.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'order_id' => [
                    'type' => 'integer',
                    'description' => 'The order ID',
                ],
            ],
            'required' => ['order_id'],
        ];
    }

    public function getAccessLevel(): AccessLevel
    {
        return AccessLevel::READ;
    }

    public function getDomain(): Domain
    {
        return Domain::COMMERCE;
    }

    public function execute(array $params): array
    {
        if ($error = $this->validateRequired($params, ['order_id'])) {
            return $error;
        }

        $order = OrderQuery::create()
            ->filterById((int)$params['order_id'])
            ->findOne();

        if ($order === null) {
            return $this->error('Order not found', 'NOT_FOUND');
        }

        // Get items
        $items = [];
        foreach ($order->getOrderProducts() as $op) {
            $items[] = [
                'id' => $op->getId(),
                'product_ref' => $op->getProductRef(),
                'product_sale_elements_ref' => $op->getProductSaleElementsRef(),
                'title' => $op->getTitle(),
                'chapo' => $op->getChapo(),
                'quantity' => $op->getQuantity(),
                'price' => $op->getPrice(),
                'promo_price' => $op->getPromoPrice(),
                'was_in_promo' => (bool)$op->getWasInPromo(),
                'tax_rule_title' => $op->getTaxRuleTitle(),
            ];
        }

        // Get delivery address
        $deliveryAddress = $order->getOrderAddressRelatedByDeliveryOrderAddressId();
        $invoiceAddress = $order->getOrderAddressRelatedByInvoiceOrderAddressId();

        $formatAddress = function($addr) {
            if (!$addr) return null;
            return [
                'firstname' => $addr->getFirstname(),
                'lastname' => $addr->getLastname(),
                'company' => $addr->getCompany(),
                'address1' => $addr->getAddress1(),
                'address2' => $addr->getAddress2(),
                'zipcode' => $addr->getZipcode(),
                'city' => $addr->getCity(),
                'country_id' => $addr->getCountryId(),
                'phone' => $addr->getPhone(),
            ];
        };

        return $this->success([
            'order' => [
                'id' => $order->getId(),
                'ref' => $order->getRef(),
                'customer_id' => $order->getCustomerId(),
                'status_id' => $order->getStatusId(),
                'currency_code' => $order->getCurrency()?->getCode(),
                'currency_rate' => $order->getCurrencyRate(),
                'total_amount' => $order->getTotalAmount(),
                'postage' => $order->getPostage(),
                'postage_tax' => $order->getPostageTax(),
                'discount' => $order->getDiscount(),
                'payment_module' => $order->getPaymentModuleId(),
                'delivery_module' => $order->getDeliveryModuleId(),
                'delivery_ref' => $order->getDeliveryRef(),
                'items' => $items,
                'delivery_address' => $formatAddress($deliveryAddress),
                'invoice_address' => $formatAddress($invoiceAddress),
                'created_at' => $order->getCreatedAt()?->format('c'),
                'updated_at' => $order->getUpdatedAt()?->format('c'),
            ],
        ]);
    }
}
