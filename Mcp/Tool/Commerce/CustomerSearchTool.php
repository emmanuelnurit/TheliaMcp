<?php

namespace TheliaMcp\Mcp\Tool\Commerce;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;
use Thelia\Model\CustomerQuery;
use Propel\Runtime\ActiveQuery\Criteria;

class CustomerSearchTool extends AbstractTool
{
    public function getName(): string
    {
        return 'customer_search';
    }

    public function getDescription(): string
    {
        return 'Search for customers by email, name, or reference.';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'query' => [
                    'type' => 'string',
                    'description' => 'Search query (searches in email, firstname, lastname)',
                ],
                'email' => [
                    'type' => 'string',
                    'description' => 'Exact email filter',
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
        $query = CustomerQuery::create()
            ->orderByCreatedAt(Criteria::DESC);

        // Exact email
        if (!empty($params['email'])) {
            $query->filterByEmail($params['email']);
        }
        // Search query
        elseif (!empty($params['query'])) {
            $searchTerm = '%' . $params['query'] . '%';
            $query->filterByEmail($searchTerm, Criteria::LIKE)
                ->_or()
                ->filterByFirstname($searchTerm, Criteria::LIKE)
                ->_or()
                ->filterByLastname($searchTerm, Criteria::LIKE);
        }

        $query = $this->paginate($query, $params);

        $customers = [];
        foreach ($query->find() as $customer) {
            $customers[] = [
                'id' => $customer->getId(),
                'ref' => $customer->getRef(),
                'email' => $customer->getEmail(),
                'firstname' => $customer->getFirstname(),
                'lastname' => $customer->getLastname(),
                'created_at' => $customer->getCreatedAt()?->format('c'),
            ];
        }

        return $this->success([
            'customers' => $customers,
            'count' => count($customers),
        ]);
    }
}
