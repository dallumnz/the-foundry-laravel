<?php

namespace TheFoundry\Foundry\Console;

use Illuminate\Console\Command;
use TheFoundry\Foundry\AgentCompiler;
use Illuminate\Support\Facades\File;

class SyncSkillsCommand extends Command
{
    protected $signature = 'foundry:sync-skills
                            {--agent= : Specific agent to sync}
                            {--all : Sync all agents}';

    protected $description = 'Compile Foundry agents with Laravel Boost skills';

    public function handle(AgentCompiler $compiler): int
    {
        if (!$this->option('all') && !$this->option('agent')) {
            $this->error('Use --all to sync all agents or --agent=<name> for specific agent');
            return 1;
        }

        $agents = $this->option('all')
            ? $this->getAllAgents()
            : [$this->option('agent')];

        foreach ($agents as $agent) {
            $this->syncAgent($compiler, $agent);
        }

        $this->info('Skill sync complete!');
        return 0;
    }

    protected function syncAgent(AgentCompiler $compiler, string $agentName): void
    {
        $this->info("Syncing {$agentName}...");

        try {
            $outputPath = base_path(".agents/foundry/{$agentName}.md");
            $compiler->publish($agentName, $outputPath);

            $this->info("  ✓ Compiled to {$outputPath}");

            // Show which skills were injected
            $content = File::get($outputPath);
            preg_match_all('/<!-- BEGIN SKILL: (.+?) -->/', $content, $matches);

            foreach ($matches[1] as $skill) {
                $this->info("  ✓ Injected skill: {$skill}");
            }

            if (empty($matches[1])) {
                $this->comment("  - No skills injected (agent doesn't use skills or skills not found)");
            }
        } catch (\Exception $e) {
            $this->error("  ✗ Failed: {$e->getMessage()}");
        }
    }

    protected function getAllAgents(): array
    {
        return [
            'orchestrator',
            'project-smith',
            'schema-smith',
            'flux-smith',
            'frontend-smith',
            'api-smith',
            'test-smith',
            'quality-smith',
            'database-smith',
            'security-smith',
            'git-smith',
        ];
    }
}
