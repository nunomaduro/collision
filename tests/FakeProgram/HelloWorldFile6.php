<?php

declare(strict_types=1);

namespace Tests\FakeProgram;

class HelloWorldFile6
{
    public static function say(string $name)
    {
        return new FakeException("Hello $name, <info>\<b\></info>");
    }
}
