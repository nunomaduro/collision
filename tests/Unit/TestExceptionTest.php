<?php

declare(strict_types=1);

namespace Tests\Unit;

use NunoMaduro\Collision\Exceptions\TestException;
use PHPUnit\Event\Code\Throwable;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Formatter\OutputFormatter;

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

    #[Test]
    public function it_keeps_console_tags_in_diffs(): void
    {
        $message = <<<'EOF'
Failed asserting that <info> matches.
--- Expected
+++ Actual
@@ @@
 <error>
-  <info>Foo\</info>
+  Foo\
 </error>
EOF;

        $expect = <<<'EOF'
Failed asserting that <info> matches.
   <error>
  -  <info>Foo\</info>
  +  Foo\
   </error>

EOF;

        $testException = new TestException(new Throwable(self::class, $message, 'description', '', null), false);

        $this->assertSame($expect, (new OutputFormatter)->format($testException->getMessage()));
    }

    #[Test]
    public function it_keeps_console_tags_when_shortening_contains_error_messages(): void
    {
        $message = <<<'EOF'
Failed asserting that '<info>bar</info>' [ASCII](length: 16) contains "foo\" [ASCII](length: 4).
EOF;

        $expect = <<<'EOF'
Expected: <info>bar</info>

  To contain: foo\

EOF;

        $testException = new TestException(new Throwable(self::class, $message, 'description', '', null), false);

        $this->assertSame($expect, (new OutputFormatter)->format($testException->getMessage()));
    }
}
