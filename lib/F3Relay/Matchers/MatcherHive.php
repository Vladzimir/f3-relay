<?php

declare(strict_types=1);

namespace F3Relay\Matchers;

use Base;

final class MatcherHive
{
    use TraitNegativeResult;

    private string $key;
    private string $pattern;

    public function __construct(string $key, string $pattern)
    {
        $this->key = $key;
        $this->pattern = $this->getValue($pattern);
    }

    public function __invoke(): bool
    {
        return fnmatch($this->pattern, (string)Base::instance()->get($this->key)) === $this->result;
    }
}