# The Foundry 🏭

Multi-agent development workflow system for Laravel projects. Integrates with Laravel Boost to inject domain-specific skills into specialized AI agents.

## Installation

```bash
composer require the-foundry/foundry --dev
php artisan foundry:install
```

## Smiths

| Smith | Responsibility | Skills |
|-------|---------------|--------|
| Orchestrator | Workflow management | - |
| Project Smith | Task planning | - |
| Schema Smith | Database design | laravel-best-practices |
| API Smith | REST API design | laravel-best-practices |
| Flux Smith | Livewire + FluxUI | fluxui-development, livewire-development |
| Frontend Smith | Tailwind CSS | tailwindcss-development |
| Test Smith | Pest testing | pest-testing |
| Quality Smith | Consistency checks | - |
| Security Smith | Auth + vulnerabilities | fortify-development |
| Database Smith | Migrations + optimization | - |
| Git Smith | Commits + PRs | - |

## Commands

```bash
# Install Foundry and compile agents
php artisan foundry:install

# Sync skills with agents
php artisan foundry:sync-skills --all
php artisan foundry:sync-skills --agent=flux-smith

# List available skills
php artisan boost:add-skill --list
```

## Workflow

```
User Request
    ↓
Orchestrator → Project Smith → TASKS.md
    ↓
Schema Smith → Migrations, Models
    ↓
API/Flux Smith → Controllers, Components
    ↓
Frontend Smith → Tailwind consistency
    ↓
Test Smith → Pest tests
    ↓
Quality Smith → Consistency check
    ↓
Security Smith → Auth validation
    ↓
Git Smith → Commit
    ↓
Complete
```

## Configuration

Publish config to customize:

```bash
php artisan vendor:publish --tag=foundry-config
```

## License

MIT
