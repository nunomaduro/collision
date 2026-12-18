<?php

declare(strict_types=1);

namespace TestCaseWithRestrictedWarnings;

function warning_inside_the_source(): ?int
{
    $values = [];

    return $values['inside'];
}
