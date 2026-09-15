<?php
// ponytail: minimal regression guard for 500ms serve lag; ceiling = artisan serve single-worker.
// Upgrade path: when prod moves to php-fpm/octane, drop this test.

use PHPUnit\Framework\TestCase;

final class Lag500RegressionTest extends TestCase
{
    public function test_app_has_no_sleep_delay(): void
    {
        $hits = [];
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__.'/../../app')) as $f) {
            if (!$f->isFile() || $f->getExtension() !== 'php') continue;
            $c = file_get_contents($f->getPathname());
            if (preg_match('/\b(usleep|sleep)\s*\(/', $c)) $hits[] = $f->getPathname();
        }
        $this->assertSame([], $hits, 'app/ must not contain sleep/usleep (lag source)');
    }

    public function test_deployed_unit_respects_workers(): void
    {
        $unit = file_get_contents(__DIR__.'/../../deploy/maju-jaya-rental.service');
        $this->assertStringContainsString('--no-reload', $unit, 'unit must have --no-reload or PHP_CLI_SERVER_WORKERS is ignored');
        $this->assertStringContainsString('artisan serve', $unit);
    }

    public function test_env_workers_configured(): void
    {
        $envExample = file_get_contents(__DIR__.'/../../.env.example');
        $this->assertMatchesRegularExpression('/PHP_CLI_SERVER_WORKERS=\d+/', $envExample);
    }
}
