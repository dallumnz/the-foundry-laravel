<?php

namespace TheFoundry\Foundry;

use Illuminate\Support\Facades\File;

class AgentCompiler
{
    public function __construct(protected SkillLoader $skills)
    {
    }

    /**
     * Compile an agent prompt with skill injections
     */
    public function compile(string $agentName): string
    {
        $agentPath = __DIR__."/../agents/{$agentName}.md";

        if (!File::exists($agentPath)) {
            throw new \InvalidArgumentException("Agent '{$agentName}' not found");
        }

        $content = File::get($agentPath);

        // Replace skill placeholders with actual content
        $content = preg_replace_callback(
            '/\{\{\s*skill\([\'"](.+?)[\'"]\)\s*\}\}/',
            function ($matches) {
                $skillName = $matches[1];
                $skillContent = $this->skills->load($skillName);

                if ($skillContent === null) {
                    return "<!-- Skill '{$skillName}' not found in .agents/skills/ -->";
                }

                return "<!-- BEGIN SKILL: {$skillName} -->\n{$skillContent}\n<!-- END SKILL: {$skillName} -->";
            },
            $content
        );

        // Handle conditional skills
        $content = preg_replace_callback(
            '/\{\{\s*if_skill\([\'"](.+?)[\'"]\)\s*\}\}(.+?)\{\{\s*endif_skill\s*\}\}/s',
            function ($matches) {
                $skillName = $matches[1];
                $blockContent = $matches[2];

                if ($this->skills->exists($skillName)) {
                    return $blockContent;
                }

                return '';
            },
            $content
        );

        return $content;
    }

    /**
     * Compile and save agent to project
     */
    public function publish(string $agentName, string $outputPath): void
    {
        $compiled = $this->compile($agentName);
        File::ensureDirectoryExists(dirname($outputPath));
        File::put($outputPath, $compiled);
    }
}
