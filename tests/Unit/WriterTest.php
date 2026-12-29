<?php

declare(strict_types=1);

namespace Tests\Unit;

use NunoMaduro\Collision\ConsoleColor;
use NunoMaduro\Collision\Highlighter;
use NunoMaduro\Collision\SolutionsRepositories\NullSolutionsRepository;
use NunoMaduro\Collision\Writer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Tests\FakeProgram\HelloWorldFile1;
use Tests\FakeProgram\HelloWorldFile4;
use Tests\FakeProgram\HelloWorldFile5;
use Tests\FakeProgram\HelloWorldFile6;
use Tests\FakeProgram\vendor\HelloWorldVendorFile;
use Whoops\Exception\Frame;
use Whoops\Exception\Inspector;

class WriterTest extends TestCase
{
    #[Test]
    public function it_gets_the_output(): void
    {
        $writer = new Writer(new NullSolutionsRepository, $output = new ConsoleOutput);

        $this->assertEquals($writer->getOutput(), $output);
    }

    #[Test]
    public function it_sets_the_output(): void
    {
        $writer = (new Writer)->setOutput($output = new ConsoleOutput);

        $this->assertEquals($writer->getOutput(), $output);
    }

    #[Test]
    public function it_writes_the_exception(): void
    {
        $inspector = new Inspector(HelloWorldFile1::say());

        ($writer = $this->createWriter())->write($inspector);
        $space = ' ';

        $result = <<<EOF

   Tests\FakeProgram\FakeException$space

  Fail description

  at tests/FakeProgram/HelloWorldFile3.php:11
      7▕ class HelloWorldFile3
      8▕ {
      9▕     public static function say()
     10▕     {
  ➜  11▕         return new FakeException('Fail description');
     12▕     }
     13▕ }
     14▕

  1   tests/FakeProgram/HelloWorldFile2.php:11
      Tests\FakeProgram\HelloWorldFile3::say()

  2   tests/FakeProgram/HelloWorldFile1.php:11
      Tests\FakeProgram\HelloWorldFile2::say()


EOF;

        $this->assertEquals(
            $writer->getOutput()
                ->fetch(),
            $result
        );
    }

    #[Test]
    public function it_writes_details(): void
    {
        $inspector = new Inspector(HelloWorldFile1::say());

        $writer = $this->createWriter();
        $writer->getOutput()->setVerbosity(OutputInterface::VERBOSITY_DEBUG);

        $writer->write($inspector);
        $space = ' ';

        $result = <<<EOF

   Tests\FakeProgram\FakeException$space

  Fail description

  at tests/FakeProgram/HelloWorldFile3.php:11
      7▕ class HelloWorldFile3
      8▕ {
      9▕     public static function say()
     10▕     {
  ➜  11▕         return new FakeException('Fail description');
     12▕     }
     13▕ }
     14▕

  1   tests/FakeProgram/HelloWorldFile2.php:11
      Tests\FakeProgram\HelloWorldFile3::say()

  2   tests/FakeProgram/HelloWorldFile1.php:11
      Tests\FakeProgram\HelloWorldFile2::say()


EOF;

        $this->assertStringContainsString($result, $writer->getOutput()->fetch());
    }

    #[Test]
    public function it_ignores_closures(): void
    {
        $inspector = new Inspector(HelloWorldFile1::say());

        ($writer = $this->createWriter())->ignoreFilesIn([function (Frame $frame) {
            return str_contains($frame->getFile(), 'FakeProgram');
        }])
            ->write($inspector);

        $space = ' ';

        $result = <<<EOF

   Tests\FakeProgram\FakeException$space

  Fail description

  at tests/Unit/WriterTest.php
EOF;

        $this->assertStringContainsString(
            $result,
            $writer->getOutput()->fetch()
        );
    }

    #[Test]
    public function it_ignores_folders(): void
    {
        $inspector = new Inspector(HelloWorldFile1::say());

        ($writer = $this->createWriter())->ignoreFilesIn(['*/FakeProgram/*'])
            ->write($inspector);

        $space = ' ';

        $result = <<<EOF

   Tests\FakeProgram\FakeException$space

  Fail description

  at tests/Unit/WriterTest.php
EOF;

        $this->assertStringContainsString(
            $result,
            $writer->getOutput()
                ->fetch()
        );
    }

    #[Test]
    public function it_hides_editor(): void
    {
        $inspector = new Inspector(HelloWorldFile1::say());

        ($writer = $this->createWriter())->showEditor(false)
            ->write($inspector);

        $space = ' ';

        $result = <<<EOF

   Tests\FakeProgram\FakeException$space

  Fail description

  1   tests/FakeProgram/HelloWorldFile2.php:11
      Tests\FakeProgram\HelloWorldFile3::say()

  2   tests/FakeProgram/HelloWorldFile1.php:11
      Tests\FakeProgram\HelloWorldFile2::say()
EOF;

        $this->assertStringContainsString(
            $result,
            $writer->getOutput()
                ->fetch()
        );
    }

    #[Test]
    public function it_hides_trace(): void
    {
        $inspector = new Inspector(HelloWorldFile1::say());

        ($writer = $this->createWriter())->showTrace(false)
            ->write($inspector);

        $space = ' ';

        $result = <<<EOF

   Tests\FakeProgram\FakeException$space

  Fail description

  at tests/FakeProgram/HelloWorldFile3.php:11
      7▕ class HelloWorldFile3
      8▕ {
      9▕     public static function say()
     10▕     {
  ➜  11▕         return new FakeException('Fail description');
     12▕     }
     13▕ }
     14▕

EOF;

        $this->assertStringContainsString(
            $result,
            $writer->getOutput()
                ->fetch()
        );
    }

    #[Test]
    public function it_supports_renderless_contracts(): void
    {
        $inspector = new Inspector(HelloWorldFile4::say());

        ($writer = $this->createWriter())->write($inspector);

        $result = <<<EOF

   Tests\FakeProgram\FakeRenderlessException \n
  Fail renderless description\n
EOF;

        $this->assertEquals(
            $writer->getOutput()
                ->fetch(),
            $result
        );
    }

    #[Test]
    public function it_supports_custom_editor_contracts(): void
    {
        $inspector = new Inspector(HelloWorldFile5::say());

        ($writer = $this->createWriter())->write($inspector);
        $space = ' ';
        $result = <<<EOF

   Tests\FakeProgram\FakeRenderableOnCollisionEditorException$space

  Fail custom editor description

  at tests/FakeProgram/FakeRenderableOnCollisionEditorException.php:16
     12▕ {
     13▕     public function __construct(private string \$collisionFile, private int \$collisionLine, string \$message)
     14▕     {
     15▕         parent::__construct(\$message);
  ➜  16▕     }
     17▕$space
     18▕     /**
     19▕      * {@inheritDoc}
     20▕      */

  1   tests/FakeProgram/HelloWorldFile5.php:11
      Tests\FakeProgram\FakeRenderableOnCollisionEditorException::("Fail custom editor description")

  2   tests/Unit/WriterTest.php:262
      Tests\FakeProgram\HelloWorldFile5::say()


EOF;

        $this->assertEquals(
            $writer->getOutput()
                ->fetch(),
            $result
        );
    }

    #[Test]
    public function it_does_not_color_the_editor_when_the_output_is_not_decorated(): void
    {
        $color = $this->createPartialMock(ConsoleColor::class, ['isSupported']);
        $color->method('isSupported')->willReturn(true);

        $writer = new Writer(new NullSolutionsRepository, new BufferedOutput, null, new Highlighter($color));
        $writer->write(new Inspector(HelloWorldFile1::say()));

        $output = $writer->getOutput()->fetch();

        $this->assertStringContainsString('return new FakeException', $output);
        $this->assertStringNotContainsString("\e[", $output);
    }

    #[Test]
    public function it_writes_exceptions_without_a_file(): void
    {
        $exception = new \Error('Unknown named parameter $foo');
        (new \ReflectionProperty(\Error::class, 'file'))->setValue($exception, '');

        $writer = $this->createWriter();
        $writer->ignoreFilesIn(['/vendor/']);
        $writer->write(new Inspector($exception));

        $output = $writer->getOutput()->fetch();

        $this->assertStringContainsString('Unknown named parameter $foo', $output);
        $this->assertStringNotContainsString('at :0', $output);
    }

    #[Test]
    public function it_does_not_dim_vendor_frames_when_the_output_is_not_decorated(): void
    {
        $writer = $this->createWriter();
        $writer->write(new Inspector(HelloWorldVendorFile::say()));

        $output = $writer->getOutput()->fetch();

        $this->assertStringContainsString('+1 vendor frames', $output);
        $this->assertStringNotContainsString("\e[", $output);
    }

    #[Test]
    public function it_does_not_interpret_console_tags(): void
    {
        ini_set('zend.exception_ignore_args', '0');
        $inspector = new Inspector(HelloWorldFile6::say('</error>'));
        ini_restore('zend.exception_ignore_args');

        ($writer = $this->createWriter())->write($inspector);

        $output = $writer->getOutput()->fetch();

        $this->assertStringContainsString('  Hello </error>, <info>\<b\></info>', $output);
        $this->assertStringContainsString('return new FakeException("Hello $name, <info>\<b\></info>");', $output);
        $this->assertStringContainsString('HelloWorldFile6::say("</error>")', $output);
    }

    protected function createWriter()
    {
        $output = new BufferedOutput;

        $colorMock = $this->createPartialMock(ConsoleColor::class, ['isSupported']);

        return new Writer(new NullSolutionsRepository, $output, null, new Highlighter($colorMock));
    }
}
