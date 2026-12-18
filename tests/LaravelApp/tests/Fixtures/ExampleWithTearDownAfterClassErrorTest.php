<?php

declare(strict_types=1);

namespace LaravelApp\tests\Fixtures;

use RuntimeException;
use Tests\TestCase;

class ExampleWithTearDownAfterClassErrorTest extends TestCase
{
    public static function tearDownAfterClass(): void
    {
        throw new RuntimeException('Error in tearDownAfterClass');
    }

    public function test_runs_before_the_tear_down()
    {
        $this->assertTrue(true);
    }
}
