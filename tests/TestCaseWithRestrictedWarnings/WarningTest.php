<?php

declare(strict_types=1);

namespace TestCaseWithRestrictedWarnings;

use PHPUnit\Framework\TestCase;

require_once __DIR__.'/src/warnings.php';

class WarningTest extends TestCase
{
    public function test_warning_inside_the_source()
    {
        $this->assertNull(warning_inside_the_source());
    }

    public function test_warning_outside_the_source()
    {
        $values = [];

        $this->assertNull($values['outside']);
    }
}
