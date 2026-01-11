<?php

namespace TheliaMcp\Mcp\Resource;

use Thelia\Model\OrderQuery;
use Thelia\Model\CustomerQuery;
use Thelia\Model\ProductQuery;

class StatsOverviewResource extends AbstractResource
{
    public function getUri(): string
    {
        return 'thelia://stats/overview';
    }

    public function getName(): string
    {
        return 'Stats Overview';
    }

    public function getDescription(): string
    {
        return 'Sales statistics overview: revenue, orders, customers for today/week/month.';
    }

    public function read(): array
    {
        $now = new \DateTime();
        $today = (clone $now)->setTime(0, 0, 0);
        $weekAgo = (clone $now)->modify('-7 days')->setTime(0, 0, 0);
        $monthAgo = (clone $now)->modify('-30 days')->setTime(0, 0, 0);

        $data = [
            'generated_at' => $now->format('c'),
            'today' => $this->getStats($today, $now),
            'last_7_days' => $this->getStats($weekAgo, $now),
            'last_30_days' => $this->getStats($monthAgo, $now),
            'totals' => [
                'products' => ProductQuery::create()->count(),
                'customers' => CustomerQuery::create()->count(),
                'orders' => OrderQuery::create()->count(),
            ],
            'pending_orders' => OrderQuery::create()
                ->filterByStatusId([1, 2]) // Not paid, paid
                ->count(),
        ];

        return $this->formatContent($data);
    }

    private function getStats(\DateTime $from, \DateTime $to): array
    {
        $orders = OrderQuery::create()
            ->filterByCreatedAt(['min' => $from, 'max' => $to])
            ->find();

        $totalRevenue = 0;
        $orderCount = 0;

        foreach ($orders as $order) {
            $totalRevenue += $order->getTotalAmount();
            $orderCount++;
        }

        $newCustomers = CustomerQuery::create()
            ->filterByCreatedAt(['min' => $from, 'max' => $to])
            ->count();

        return [
            'revenue' => round($totalRevenue, 2),
            'orders' => $orderCount,
            'average_order' => $orderCount > 0 ? round($totalRevenue / $orderCount, 2) : 0,
            'new_customers' => $newCustomers,
        ];
    }
}
