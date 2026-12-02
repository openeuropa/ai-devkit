<?php

declare(strict_types=1);

namespace OpenEuropa\AiDevkit\Tests\Wiring;

use OpenEuropa\AiDevkit\Tests\TempProjectTrait;
use OpenEuropa\AiDevkit\Wiring\SkillsOutputConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SkillsOutputConfigTest extends TestCase
{
    use TempProjectTrait;

    public function testCreatesTheUpstreamConfigFromItsDistPointingAtKiro(): void
    {
        $root = $this->tempRoot();
        $dist = $root.'/dist.yaml';
        file_put_contents($dist, "# comment kept\nskills:\n  # Output directory\n  output_directory: .agents/skills\n  discover_composer: true\n");
        self::assertSame(SkillsOutputConfig::CREATED, SkillsOutputConfig::ensure($root, $dist));
        self::assertSame("# comment kept\nskills:\n  # Output directory\n  output_directory: .kiro/skills\n  discover_composer: true\n", file_get_contents($root.'/ai_best_practices.yaml'));
    }

    public function testCreatesAMinimalConfigWhenTheDistIsMissing(): void
    {
        $root = $this->tempRoot();
        self::assertSame(SkillsOutputConfig::CREATED, SkillsOutputConfig::ensure($root, $root.'/no-dist.yaml'));
        self::assertSame("skills:\n  output_directory: .kiro/skills\n", file_get_contents($root.'/ai_best_practices.yaml'));
    }

    /** Per-developer settings, as upstream: the file it creates is git-ignored once, with upstream's own entry. */
    public function testGitIgnoresTheConfigItCreatesAsUpstreamDoes(): void
    {
        $root = $this->tempRoot();
        file_put_contents($root.'/.gitignore', '/vendor/');
        SkillsOutputConfig::ensure($root, $root.'/no-dist.yaml');
        $ignored = "/vendor/\n# drupal/ai_best_practices: per-developer settings, see its README\n/ai_best_practices.yaml\n";
        self::assertSame($ignored, file_get_contents($root.'/.gitignore'));

        // The next developer's checkout has the committed .gitignore but no settings file yet.
        unlink($root.'/ai_best_practices.yaml');
        SkillsOutputConfig::ensure($root, $root.'/no-dist.yaml');
        self::assertSame($ignored, file_get_contents($root.'/.gitignore'));
    }

    #[DataProvider('gitIgnores')]
    public function testGitIgnoreEntryFollowsTheProjectsExistingRules(?string $before, string $after): void
    {
        $root = $this->tempRoot();
        if (null !== $before) {
            file_put_contents($root.'/.gitignore', $before);
        }
        SkillsOutputConfig::ensure($root, $root.'/no-dist.yaml');
        self::assertSame($after, file_get_contents($root.'/.gitignore'));
    }

    /**
     * @return iterable<string, array{?string, string}> .gitignore before => after
     */
    public static function gitIgnores(): iterable
    {
        $entry = "# drupal/ai_best_practices: per-developer settings, see its README\n/ai_best_practices.yaml\n";
        yield 'missing .gitignore is created' => [null, $entry];
        yield 'negation is the project choice' => ["!/ai_best_practices.yaml\n", "!/ai_best_practices.yaml\n"];
        yield 'project rule without slash is kept' => ["ai_best_practices.yaml\n", "ai_best_practices.yaml\n"];
        yield 'comment is not a rule' => ["# ai_best_practices.yaml\n", "# ai_best_practices.yaml\n".$entry];
    }

    /** A symlinked .gitignore may be shared with other projects, so its target keeps its contents. */
    public function testSymlinkedGitIgnoreTargetKeepsItsContents(): void
    {
        $root = $this->tempRoot();
        $target = $this->tempRoot().'/shared.gitignore';
        file_put_contents($target, "/vendor/\n");
        symlink($target, $root.'/.gitignore');
        SkillsOutputConfig::ensure($root, $root.'/no-dist.yaml');
        self::assertSame("/vendor/\n", file_get_contents($target));
    }

    public function testLeavesAnExistingConfigAloneAndReportsWhetherItPointsAtKiro(): void
    {
        $root = $this->tempRoot();
        file_put_contents($root.'/ai_best_practices.yaml', "skills:\n  output_directory: .kiro/skills\n");
        self::assertSame(SkillsOutputConfig::OK, SkillsOutputConfig::ensure($root, $root.'/dist.yaml'));

        file_put_contents($root.'/ai_best_practices.yaml', "skills:\n  output_directory: .agents/skills\n");
        self::assertSame(SkillsOutputConfig::ELSEWHERE, SkillsOutputConfig::ensure($root, $root.'/dist.yaml'));
        self::assertSame("skills:\n  output_directory: .agents/skills\n", file_get_contents($root.'/ai_best_practices.yaml'));

        file_put_contents($root.'/ai_best_practices.yaml', "skills: [\n");
        self::assertSame(SkillsOutputConfig::MALFORMED, SkillsOutputConfig::ensure($root, $root.'/dist.yaml'));
        self::assertSame("skills: [\n", file_get_contents($root.'/ai_best_practices.yaml'), 'a malformed file is not rewritten');
    }
}
