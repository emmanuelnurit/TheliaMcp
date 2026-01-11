<?php

namespace TheliaMcp\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use TheliaMcp\Mcp\Server\McpServer;
use TheliaMcp\Mcp\Server\StdioTransport;
use TheliaMcp\Mcp\Tool\ToolRegistry;
use TheliaMcp\Mcp\Resource\ResourceRegistry;

#[AsCommand(
    name: 'mcp:serve',
    description: 'Start the MCP server'
)]
class McpServerCommand extends Command
{
    protected function configure(): void
    {
        $this
            ->addOption(
                'transport',
                't',
                InputOption::VALUE_REQUIRED,
                'Transport type: stdio or http',
                'stdio'
            )
            ->addOption(
                'port',
                'p',
                InputOption::VALUE_REQUIRED,
                'HTTP port (only for http transport)',
                '8080'
            )
            ->addOption(
                'debug',
                'd',
                InputOption::VALUE_NONE,
                'Enable debug output'
            );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $transport = $input->getOption('transport');
        $debug = $input->getOption('debug');

        // Build registries
        $toolRegistry = $this->buildToolRegistry();
        $resourceRegistry = $this->buildResourceRegistry();

        // Create server
        $server = new McpServer($toolRegistry, $resourceRegistry);

        if ($transport === 'stdio') {
            $debugOutput = $debug ? $output : null;
            $stdioTransport = new StdioTransport($debugOutput);

            // Handle SIGINT for graceful shutdown
            if (function_exists('pcntl_signal')) {
                pcntl_signal(SIGINT, function() use ($stdioTransport) {
                    $stdioTransport->stop();
                });
            }

            $stdioTransport->start($server);

        } elseif ($transport === 'http') {
            $output->writeln('<error>HTTP transport not implemented yet</error>');
            return Command::FAILURE;
        } else {
            $output->writeln("<error>Unknown transport: $transport</error>");
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    private function buildToolRegistry(): ToolRegistry
    {
        $registry = new ToolRegistry();

        // Catalog tools
        $registry->register(new \TheliaMcp\Mcp\Tool\Catalog\ProductSearchTool());
        $registry->register(new \TheliaMcp\Mcp\Tool\Catalog\ProductGetTool());
        $registry->register(new \TheliaMcp\Mcp\Tool\Catalog\CategoryListTool());
        $registry->register(new \TheliaMcp\Mcp\Tool\Catalog\CategoryGetTool());
        $registry->register(new \TheliaMcp\Mcp\Tool\Catalog\BrandListTool());
        $registry->register(new \TheliaMcp\Mcp\Tool\Catalog\BrandGetTool());

        // Commerce tools
        $registry->register(new \TheliaMcp\Mcp\Tool\Commerce\CustomerSearchTool());
        $registry->register(new \TheliaMcp\Mcp\Tool\Commerce\CustomerGetTool());
        $registry->register(new \TheliaMcp\Mcp\Tool\Commerce\OrderListTool());
        $registry->register(new \TheliaMcp\Mcp\Tool\Commerce\OrderGetTool());

        return $registry;
    }

    private function buildResourceRegistry(): ResourceRegistry
    {
        $registry = new ResourceRegistry();

        $registry->register(new \TheliaMcp\Mcp\Resource\StoreConfigResource());
        $registry->register(new \TheliaMcp\Mcp\Resource\CategoriesTreeResource());
        $registry->register(new \TheliaMcp\Mcp\Resource\StatsOverviewResource());

        return $registry;
    }
}
