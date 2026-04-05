<?php

namespace TheFoundry\Foundry\Console;

use Illuminate\Console\Command;

class UpdateCommand extends Command
{
    protected $signature = 'foundry:update';

    protected $description = 'Update The Foundry to the latest version';

    public function handle(): int
    {
        $this->info('Updating The Foundry...');

        // Re-publish config if changed
        $this->call('vendor:publish', [
            '--tag' => 'foundry-config',
            '--force' => true,
        ]);

        // Re-compile all agents with latest skills
        $this->call('foundry:sync-skills', ['--all' => true]);

        $this->info('✓ Foundry updated successfully!');

        return 0;
    }
}
