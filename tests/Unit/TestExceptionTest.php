<?php

declare(strict_types=1);

namespace Tests\Unit;

use NunoMaduro\Collision\Exceptions\TestException;
use PHPUnit\Event\Code\Throwable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TestExceptionTest extends TestCase
{
    #[Test]
    public function it_shortens_contains_error_messages(): void
    {
        $message = <<<'EOF'
  Failed asserting that 'aaa
bbb
ccc
ddd
eee
fff' [UTF-8](length: 10248) does not contain "Pest" [UTF-8](length: 4).
EOF;

        $expect = <<<'EOF'
Expected: aaa
  bbb
  ccc
  ... (3 more lines)

  Not to contain: Pest
EOF;

        $testException = new TestException(new Throwable(self::class, $message, 'description', '', null), false);

        $this->assertStringContainsString($expect, strip_tags($testException->getMessage()));
    }

    #[Test]
    public function it_shortens_not_contain_error_messages(): void
    {
        $message = <<<'EOF'
  Failed asserting that 'aaa
bbb
ccc
ddd
eee
fff' [UTF-8](length: 10248) contains "Pest" [UTF-8](length: 4).
EOF;

        $expect = <<<'EOF'
Expected: aaa
  bbb
  ccc
  ... (3 more lines)

  To contain: Pest
EOF;

        $testException = new TestException(new Throwable(self::class, $message, 'description', '', null), false);

        $this->assertStringContainsString($expect, strip_tags($testException->getMessage()));
    }

    #[Test]
    public function it_keeps_the_custom_message_when_shortening_contains_error_messages(): void
    {
        $message = <<<'EOF'
My custom message.
Failed asserting that 'bar' [ASCII](length: 3) contains "foo" [ASCII](length: 3).
EOF;

        $expect = <<<'EOF'
My custom message.
Expected: bar

  To contain: foo
EOF;

        $testException = new TestException(new Throwable(self::class, $message, 'description', '', null), false);

        $this->assertStringStartsWith($expect, strip_tags($testException->getMessage()));
    }
}
