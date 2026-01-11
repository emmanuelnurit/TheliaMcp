<?php

namespace TheliaMcp\Mcp\Server;

use Symfony\Component\Console\Output\OutputInterface;

class StdioTransport implements TransportInterface
{
    private bool $running = false;
    private $stdin;
    private $stdout;
    private ?OutputInterface $debugOutput;

    public function __construct(?OutputInterface $debugOutput = null)
    {
        $this->debugOutput = $debugOutput;
    }

    public function start(McpServer $server): void
    {
        $this->running = true;
        $this->stdin = fopen('php://stdin', 'r');
        $this->stdout = fopen('php://stdout', 'w');

        if ($this->stdin === false || $this->stdout === false) {
            throw new \RuntimeException('Failed to open stdio streams');
        }

        stream_set_blocking($this->stdin, true);

        $this->debug('MCP Server started (stdio transport)');

        while ($this->running) {
            $line = fgets($this->stdin);

            if ($line === false) {
                break;
            }

            $line = trim($line);

            if (empty($line)) {
                continue;
            }

            $this->debug("Received: $line");

            $response = $server->handleMessage($line);

            if ($response !== null) {
                $this->send($response);
            }
        }

        $this->stop();
    }

    public function stop(): void
    {
        $this->running = false;

        if (is_resource($this->stdin)) {
            fclose($this->stdin);
        }

        if (is_resource($this->stdout)) {
            fclose($this->stdout);
        }

        $this->debug('MCP Server stopped');
    }

    public function send(string $message): void
    {
        $this->debug("Sending: $message");
        fwrite($this->stdout, $message . "\n");
        fflush($this->stdout);
    }

    private function debug(string $message): void
    {
        if ($this->debugOutput !== null) {
            $this->debugOutput->writeln("<comment>[DEBUG]</comment> $message");
        }
    }
}
