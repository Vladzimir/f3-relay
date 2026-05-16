<?php

declare(strict_types=1);

namespace F3Relay\Matchers;

use Base;

class MatcherPattern
{
    use TraitNegativeResult;

    private Base $f3;
    private int $flags;
    private string $pattern;
    private $source;

    public function __construct(string $pattern, int $flags = 0, callable|string $source = 'PATH')
    {
        $this->pattern = $this->getValue($pattern);
        $this->flags = $flags;
        $this->source = $source;
        $this->f3 = Base::instance();
    }

    public function __invoke(): bool
    {
        return fnmatch($this->pattern, $this->resolveSubject(), $this->flags) === $this->result;
    }

    private function resolveSubject(): string
    {
        if (is_callable($this->source)) {
            return (string)($this->source)($this->f3);
        }

        return (string)$this->f3->get($this->source);
    }
}