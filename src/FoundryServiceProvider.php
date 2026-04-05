<?php

namespace TheFoundry\Foundry;

use Illuminate\Support\ServiceProvider;

class FoundryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/foundry.php',
            'foundry'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../stubs/opencode.jsonc' => base_path('.opencode/opencode.jsonc'),
            ], 'foundry-config');

            $this->publishes([
                __DIR__.'/../agents/' => base_path('.agents/foundry/'),
            ], 'foundry-agents');

            $this->commands([
                Console\InstallCommand::class,
                Console\UpdateCommand::class,
                Console\SyncSkillsCommand::class,
            ]);
        }
    }
}
