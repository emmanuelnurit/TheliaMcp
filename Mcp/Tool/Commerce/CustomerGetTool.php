<?php

namespace TheliaMcp\Mcp\Tool\Commerce;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\CustomerQuery;
use Thelia\Model\OrderQuery;

class CustomerGetTool extends AbstractTool
{
    public function getName(): string
    {
        return 'customer_get';
    }

    public function getDescription(): string
    {
        return 'Get detailed information about a customer including addresses and order summary.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'customer_id' => [
                    'type' => 'integer',
                    'description' => 'The customer ID',
                ],
            ],
            'required' => ['customer_id'],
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
        if ($error = $this->validateRequired($params, ['customer_id'])) {
            return $error;
        }

        $customer = CustomerQuery::create()
            ->filterById((int)$params['customer_id'])
            ->findOne();

        if ($customer === null) {
            return $this->error('Customer not found', 'NOT_FOUND');
        }

        // Get addresses
        $addresses = [];
        foreach ($customer->getAddresses() as $address) {
            $addresses[] = [
                'id' => $address->getId(),
                'label' => $address->getLabel(),
                'firstname' => $address->getFirstname(),
                'lastname' => $address->getLastname(),
                'address1' => $address->getAddress1(),
                'address2' => $address->getAddress2(),
                'zipcode' => $address->getZipcode(),
                'city' => $address->getCity(),
                'country_id' => $address->getCountryId(),
                'is_default' => (bool)$address->getIsDefault(),
            ];
        }

        // Order summary - calculate total from orders using getTotalAmount() method
        $orders = OrderQuery::create()
            ->filterByCustomerId($customer->getId())
            ->find();

        $orderCount = count($orders);
        $totalSpent = 0.0;

        foreach ($orders as $order) {
            $totalSpent += $order->getTotalAmount();
        }

        return $this->success([
            'customer' => [
                'id' => $customer->getId(),
                'ref' => $customer->getRef(),
                'civility_id' => $customer->getTitleId(),
                'email' => $customer->getEmail(),
                'firstname' => $customer->getFirstname(),
                'lastname' => $customer->getLastname(),
                'reseller' => (bool)$customer->getReseller(),
                'discount' => $customer->getDiscount(),
                'enabled' => (bool)$customer->getEnable(),
                'addresses' => $addresses,
                'order_count' => $orderCount,
                'total_spent' => round($totalSpent, 2),
                'created_at' => $customer->getCreatedAt()?->format('c'),
                'updated_at' => $customer->getUpdatedAt()?->format('c'),
            ],
        ]);
    }
}
