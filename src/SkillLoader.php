<?php

namespace TheFoundry\Foundry;

use Illuminate\Support\Facades\File;

class SkillLoader
{
    protected string $skillsPath;

    public function __construct()
    {
        $this->skillsPath = base_path('.agents/skills');
    }

    /**
     * Load a skill file if it exists
     */
    public function load(string $skillName): ?string
    {
        $skillPath = "{$this->skillsPath}/{$skillName}/SKILL.md";

        if (!File::exists($skillPath)) {
            return null;
        }

        return File::get($skillPath);
    }

    /**
     * Check if a skill exists
     */
    public function exists(string $skillName): bool
    {
        return File::exists("{$this->skillsPath}/{$skillName}/SKILL.md");
    }

    /**
     * Get all available skills
     */
    public function available(): array
    {
        if (!File::isDirectory($this->skillsPath)) {
            return [];
        }

        return collect(File::directories($this->skillsPath))
            ->map(fn ($path) => basename($path))
            ->values()
            ->toArray();
    }

    /**
     * Load multiple skills
     */
    public function loadMany(array $skillNames): array
    {
        $skills = [];

        foreach ($skillNames as $name) {
            if ($content = $this->load($name)) {
                $skills[$name] = $content;
            }
        }

        return $skills;
    }
}
