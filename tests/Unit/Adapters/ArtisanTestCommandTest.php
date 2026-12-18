<?php

declare(strict_types=1);

namespace Tests\Unit\Adapters;

use PHPUnit\Framework\Attributes\AfterClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

class ArtisanTestCommandTest extends TestCase
{
    #[Test]
    public function test_coverage(): void
    {
        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--group', 'coverage']);
        $this->assertStringContainsString('Models/User', $output);
        $this->assertStringContainsString('0.0', $output);
        $this->assertStringContainsString('Http/Controllers/Controller', $output);
        $this->assertStringContainsString('100.0', $output);
        $this->assertStringContainsString('Total: ', $output);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--parallel', '--group', 'coverage']);
        $this->assertStringContainsString('Models/User', $output);
        $this->assertStringContainsString('0.0', $output);
        $this->assertStringContainsString('Total: ', $output);
    }

    #[Test]
    public function test_min_coverage(): void
    {
        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--min=0', '--group', 'coverage'], 0);
        $this->assertStringContainsString('Total: ', $output);
        $this->assertStringNotContainsString('Code coverage below expected', $output);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--min=10', '--parallel', '--group', 'coverage'], 1);
        $this->assertStringContainsString('Total: ', $output);
        $this->assertStringContainsString('Code coverage below expected', $output);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--min=99', '--group', 'coverage'], 1);
        $this->assertStringContainsString('Total: ', $output);
        $this->assertStringContainsString('Code coverage below expected', $output);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--min=99', '--parallel', '--group', 'coverage'], 1);
        $this->assertStringContainsString('Total: ', $output);
        $this->assertStringContainsString('Code coverage below expected', $output);
    }

    #[Test]
    public function test_exactly_coverage(): void
    {
        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--group', 'coverage'], 0);
        $this->assertMatchesRegularExpression('/Total: ([\d.]+) %/', $output);
        preg_match('/Total: ([\d.]+) %/', $output, $matches);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--exactly='.$matches[1], '--group', 'coverage'], 0);
        $this->assertStringContainsString('Total: ', $output);
        $this->assertStringNotContainsString('Code coverage not exactly', $output);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--exactly=100', '--group', 'coverage'], 1);
        $this->assertStringContainsString('Total: ', $output);
        $this->assertStringContainsString('Code coverage not exactly', $output);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--exactly=100', '--parallel', '--group', 'coverage'], 1);
        $this->assertStringContainsString('Total: ', $output);
        $this->assertStringContainsString('Code coverage not exactly', $output);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--min=99', '--exactly=0', '--group', 'coverage'], 1);
        $this->assertStringContainsString('Code coverage below expected', $output);
        $this->assertStringNotContainsString('Code coverage not exactly', $output);
    }

    #[Test]
    public function test_hide_full_coverage(): void
    {
        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--coverage', '--compact', '--group', 'coverage'], 0);
        $this->assertStringContainsString('Models/User', $output);
        $this->assertStringContainsString('0.0', $output);
        $this->assertStringNotContainsString('Http/Controllers/Controller', $output);
        $this->assertStringNotContainsString('100.0', $output);
        $this->assertStringContainsString('Total: ', $output);
    }

    #[Test]
    public function test_ansi(): void
    {
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--ansi'], 1);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--no-ansi'], 1);
    }

    #[Test]
    public function test_env(): void
    {
        if (file_exists('./vendor/bin/pest')) {
            $this->runTests([
                './vendor/bin/pest',
                '-c',
                'tests/LaravelApp/phpunit.xml',
                '--group',
                'environment',
            ]);
        }

        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--group', 'environment']);

        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--group', 'environment']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--recreate-databases', '--group', 'environment']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--drop-databases', '--group', 'environment']);
    }

    #[Test]
    public function test_env_testing(): void
    {
        file_put_contents(__DIR__.'/../../../tests/LaravelApp/.env.testing', <<<'EOF'
VAR_IN_DOT_ENV_TESTING=VAL_IN_DOT_ENV_TESTING
VAR_OVERRIDDEN_IN_PHPUNIT=VAL_THAT_SHOULD_BE_OVERRIDDEN
EOF
        );

        if (file_exists('./vendor/bin/pest')) {
            $this->runTests([
                './vendor/bin/pest',
                '-c',
                'tests/LaravelApp/phpunit.xml',
                '--group',
                'environmentTesting',
            ]);
        }

        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--group', 'environmentTesting']);

        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--group', 'environmentTesting']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--recreate-databases', '--group', 'environmentTesting']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--drop-databases', '--group', 'environmentTesting']);
    }

    #[Test]
    public function test_configuration(): void
    {
        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--configuration', 'tests/LaravelApp/phpunit.xml', '--filter=test_pass_example']);
        $this->assertStringNotContainsString('cannot be used more than once', $output);

        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--configuration=tests/LaravelApp/phpunit.xml', '--filter=test_pass_example']);
    }

    #[Test]
    public function test_parallel_profile(): void
    {
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--profile', '--filter=test_pass_example']);
    }

    #[Test]
    public function test_console_options(): void
    {
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--no-interaction', '--verbose', '--filter=test_pass_example']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '-n', '--parallel', '--filter=test_pass_example']);
    }

    #[AfterClass]
    public static function cleanUp()
    {
        @unlink(__DIR__.'/../../../tests/LaravelApp/.env.testing');
    }

    #[Test]
    public function test_extendable_custom_variables(): void
    {

        if (file_exists('./vendor/bin/pest')) {
            $this->runTests([
                './vendor/bin/pest',
                '-c',
                'tests/LaravelApp/phpunit.xml',
                '--group',
                'environmentNoCVPhpunit',
            ]);
        }

        // Without Custom Variables (-c|--custom-argument)
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--group', 'environmentNoCVPhpunit']);

        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--group', 'environmentNoCVParallel']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--recreate-databases', '--group', 'environmentNoCVParallelRecreate']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--group', 'environmentNoCVParallelRecreate', '--parallel', '--recreate-databases']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--drop-databases', '--group', 'environmentNoCVParallelDrop']);

        // With Custom Variables (-c)
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '-c', '--group', 'environmentCVPhpunit']);

        $this->runTests(['./tests/LaravelApp/artisan', 'test', '-c', '--parallel', '--group', 'environmentCVParallel']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '-c', '--parallel', '--recreate-databases', '--group', 'environmentCVParallelRecreate']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '-c', '--parallel', '--drop-databases', '--group', 'environmentCVParallelDrop']);

        // With Custom Variables (--custom-argument)
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--custom-argument', '--group', 'environmentCVPhpunit']);

        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--custom-argument', '--parallel', '--group', 'environmentCVParallel']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--custom-argument', '--parallel', '--recreate-databases', '--group', 'environmentCVParallelRecreate']);
        $this->runTests(['./tests/LaravelApp/artisan', 'test', '--custom-argument', '--parallel', '--drop-databases', '--group', 'environmentCVParallelDrop']);
    }

    private function runTests(array $arguments, int $expectedExitCode = 0): string
    {
        $arguments = array_merge($arguments, [
            '--colors=never',
        ]);

        $process = new Process($arguments, (string) getcwd(), [
            'XDEBUG_MODE' => 'coverage',
        ]);

        $process->setPty(false);
        $process->run();

        $output = $process->getOutput();

        $failedOutput = <<<EOF
--- ASSERTION FAIL RECAP ---
$output
----------------------------
EOF;

        $this->assertEquals($expectedExitCode, $process->getExitCode(), $failedOutput);

        $output = str_replace(["\r\n", "\r"], "\n", $output);

        return $output;
    }

    #[Test]
    public function test_profile(): void
    {
        if (! file_exists('./vendor/bin/pest')) {
            $this->markTestSkipped('Pest is not installed.');
        }

        $output = $this->runTests([
            './vendor/bin/pest',
            '--profile',
            '-c',
            'tests/LaravelApp/phpunit.xml',
            '--filter=ExampleTest',
            '--exclude-group=fail',
        ]);

        expect($output)
            ->toContain('Tests:    1 deprecated, 2 warnings, 1 risky, 1 incomplete, 2 notices, 1 todo, 1 skipped, 4 passed (9 assertions)')
            ->toContain('Top 10 slowest tests:')
            ->toContain('Tests\Feature\ExampleTest > pass example')
            ->toContain('% of ');
    }

    #[Test]
    public function test_parallel_with_pest_only_options(): void
    {
        if (! file_exists('./vendor/bin/pest')) {
            $this->markTestSkipped('Pest is not installed.');
        }

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', '--bail', '--group', 'environmentNoCVParallel']);

        if (version_compare(\Pest\version(), '4.0.0', '<')) {
            // Pest 3 ignores --colors=never in parallel mode.
            $output = (string) preg_replace('/\e\[[\d;]*m/', '', $output);
        }

        $this->assertStringContainsString('Tests:    1 passed (5 assertions)', $output);
    }

    #[Test]
    public function test_tear_down_after_class_error(): void
    {
        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', 'tests/LaravelApp/tests/Fixtures/ExampleWithTearDownAfterClassErrorTest.php'], 2);

        $this->assertStringContainsString('Error in tearDownAfterClass', $output);

        $output = $this->runTests(['./tests/LaravelApp/artisan', 'test', '--parallel', 'tests/LaravelApp/tests/Fixtures/ExampleWithTearDownAfterClassErrorTest.php'], 2);

        $this->assertStringContainsString('Error in tearDownAfterClass', $output);
    }
}
