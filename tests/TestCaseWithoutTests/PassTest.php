<?php

declare(strict_types=1);

namespace TestCaseWithoutTests;

use PHPUnit\Framework\TestCase;

class PassTest extends TestCase
{
    public function test_pass()
    {
        $this->assertTrue(true);
    }
}
