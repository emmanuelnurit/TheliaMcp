<?php

namespace TheliaMcp\Mcp\Tool\Commerce;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\OrderQuery;
use Propel\Runtime\ActiveQuery\Criteria;

class OrderListTool extends AbstractTool
{
    public function getName(): string
    {
        return 'order_list';
    }

    public function getDescription(): string
    {
        return 'List orders with filters for status, customer, date range.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'status_id' => [
                    'type' => 'integer',
                    'description' => 'Filter by order status ID',
                ],
                'customer_id' => [
                    'type' => 'integer',
                    'description' => 'Filter by customer ID',
                ],
                'date_from' => [
                    'type' => 'string',
                    'description' => 'Filter orders created after this date (ISO 8601)',
                ],
                'date_to' => [
                    'type' => 'string',
                    'description' => 'Filter orders created before this date (ISO 8601)',
                ],
                'limit' => [
                    'type' => 'integer',
                    'description' => 'Maximum number of results (default: 20)',
                ],
                'offset' => [
                    'type' => 'integer',
                    'description' => 'Offset for pagination',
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
        return Domain::COMMERCE;
    }

    public function execute(array $params): array
    {
        $query = OrderQuery::create()
            ->orderByCreatedAt(Criteria::DESC);

        if (!empty($params['status_id'])) {
            $query->filterByStatusId((int)$params['status_id']);
        }

        if (!empty($params['customer_id'])) {
            $query->filterByCustomerId((int)$params['customer_id']);
        }

        if (!empty($params['date_from'])) {
            $query->filterByCreatedAt(['min' => $params['date_from']]);
        }

        if (!empty($params['date_to'])) {
            $query->filterByCreatedAt(['max' => $params['date_to']]);
        }

        $query = $this->paginate($query, $params);

        $orders = [];
        foreach ($query->find() as $order) {
            $orders[] = [
                'id' => $order->getId(),
                'ref' => $order->getRef(),
                'customer_id' => $order->getCustomerId(),
                'status_id' => $order->getStatusId(),
                'total_amount' => $order->getTotalAmount(),
                'currency_code' => $order->getCurrency()?->getCode(),
                'payment_module' => $order->getPaymentModuleId(),
                'delivery_module' => $order->getDeliveryModuleId(),
                'created_at' => $order->getCreatedAt()?->format('c'),
            ];
        }

        return $this->success([
            'orders' => $orders,
            'count' => count($orders),
        ]);
    }
}
