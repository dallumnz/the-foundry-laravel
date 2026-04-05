<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Agent Configuration
    |--------------------------------------------------------------------------
    |
    | Configure which smiths are available and their settings.
    |
    */
    'agents' => [
        'orchestrator' => [
            'enabled' => true,
            'model' => 'opencode-go/qwen3-14b',
            'temperature' => 0.3,
        ],
        'project-smith' => [
            'enabled' => true,
            'model' => 'opencode-zen/opencode/kimi-k2.5',
            'temperature' => 0.4,
        ],
        'schema-smith' => [
            'enabled' => true,
            'model' => 'opencode-zen/opencode/kimi-k2.5',
            'temperature' => 0.3,
        ],
        'flux-smith' => [
            'enabled' => true,
            'model' => 'opencode-go/qwen3-14b',
            'temperature' => 0.3,
        ],
        'frontend-smith' => [
            'enabled' => true,
            'model' => 'opencode-zen/opencode/kimi-k2.5',
            'temperature' => 0.3,
        ],
        'api-smith' => [
            'enabled' => true,
            'model' => 'opencode-go/qwen3-14b',
            'temperature' => 0.3,
        ],
        'test-smith' => [
            'enabled' => true,
            'model' => 'opencode-zen/opencode/kimi-k2.5',
            'temperature' => 0.3,
        ],
        'quality-smith' => [
            'enabled' => true,
            'model' => 'opencode-go/kimi-k2.5',
            'temperature' => 0.2,
        ],
        'database-smith' => [
            'enabled' => true,
            'model' => 'opencode-zen/opencode/kimi-k2.5',
            'temperature' => 0.3,
        ],
        'security-smith' => [
            'enabled' => true,
            'model' => 'opencode-go/qwen3-14b',
            'temperature' => 0.3,
        ],
        'git-smith' => [
            'enabled' => true,
            'model' => 'opencode-zen/opencode/kimi-k2.5',
            'temperature' => 0.3,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Skill Mapping
    |--------------------------------------------------------------------------
    |
    | Map which Boost skills each smith should use.
    |
    */
    'skills' => [
        'flux-smith' => ['fluxui-development', 'livewire-development'],
        'frontend-smith' => ['tailwindcss-development'],
        'test-smith' => ['pest-testing'],
        'api-smith' => ['laravel-best-practices'],
        'schema-smith' => ['laravel-best-practices'],
        'security-smith' => ['fortify-development'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Workflow Settings
    |--------------------------------------------------------------------------
    |
    | Global workflow behavior settings.
    |
    */
    'workflows' => [
        'max_retries' => 2,
        'require_handoffs' => true,
        'validate_before_advance' => true,
        'min_test_coverage' => 80,
    ],

    /*
    |--------------------------------------------------------------------------
    | Paths
    |--------------------------------------------------------------------------
    |
    | Directory paths for Foundry operations.
    |
    */
    'paths' => [
        'skills' => base_path('.agents/skills'),
        'agents' => base_path('.agents/foundry'),
        'handoffs' => base_path('.foundry/handoffs'),
        'tasks' => base_path('TASKS.md'),
        'schema' => base_path('database/SCHEMA.md'),
        'api' => base_path('API.md'),
    ],
];
