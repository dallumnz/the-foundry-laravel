<?php

namespace TheFoundry\Foundry\Console;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'foundry:install';

    protected $description = 'Install The Foundry configuration and agents';

    public function handle(): int
    {
        $this->info('Installing The Foundry...');

        // Publish config
        $this->call('vendor:publish', [
            '--tag' => 'foundry-config',
            '--force' => true,
        ]);

        // Compile and publish agents
        $this->call('foundry:sync-skills', ['--all' => true]);

        $this->info('');
        $this->info('✓ The Foundry installed successfully!');
        $this->info('');
        $this->comment('  Config: .opencode/opencode.jsonc');
        $this->comment('  Agents: .agents/foundry/');
        $this->info('');
        $this->comment('  Run workflows with: opencode run "your task" --mode foundry');

        return 0;
    }
}
