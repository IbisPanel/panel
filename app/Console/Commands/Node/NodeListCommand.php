<?php

declare(strict_types=1);

namespace IbisPanel\Console\Commands\Node;

use IbisPanel\Models\Node;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('ibis:node:list {--format=text : The output format: "text" or "json". }', aliases: ['p:node:list'])]
class NodeListCommand extends Command
{
    public function handle(): int
    {
        $nodes = Node::query()->with('location')->get()->map(fn (Node $node): array => [
            'id' => $node->id,
            'uuid' => $node->uuid,
            'name' => $node->name,
            'location' => $node->location->short,
            'host' => $node->getConnectionAddress(),
        ]);

        if ($this->option('format') === 'json') {
            $this->output->write($nodes->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        } else {
            $this->table(['ID', 'UUID', 'Name', 'Location', 'Host'], $nodes->all());
        }

        $this->output->newLine();

        return 0;
    }
}
