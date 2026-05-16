<?php

declare(strict_types=1);

namespace F3Relay\Matchers;

use Base;

final class MatcherPath
{
    use TraitNegativeResult;

    private int $flags;
    private string $pattern;

    public function __construct(string $pattern, int $flags = 0)
    {
        $this->pattern = $this->getValue($pattern);
        $this->flags = $flags;
    }

    public function __invoke(): bool
    {
        return fnmatch($this->pattern, (string)Base::instance()->get('PATH'), $this->flags) === $this->result;
    }
}