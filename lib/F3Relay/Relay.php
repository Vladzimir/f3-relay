<?php

declare(strict_types=1);

namespace F3Relay;

use Base;
use Prefab;

class Relay extends Prefab
{
    private const MKEY = 'MIDDLEWARE.';
    protected Base $f3;
    private array $cursor = [];

    public function __construct()
    {
        $this->f3 = Base::instance();
    }

    public function pipe(string $key, array $middleware, int $priority = 10): void
    {
        if ($e = &$this->f3->ref(self::MKEY . $key)) {
            $e[$priority][] = $middleware;
        } else {
            $e = [$priority => [$middleware]];
        }

        krsort($e);
        unset($this->cursor[$key]);
    }

    public function run(string $key): bool
    {
        while (($middleware = $this->next($key)) !== null) {
            if ($this->f3->call($middleware) === false) {
                return false;
            }
        }

        return true;
    }

    private function flatten(array $queue): array
    {
        $flat = [];

        foreach ($queue as $items) {
            if (!is_array($items)) {
                continue;
            }

            foreach ($items as $item) {
                $flat[] = $item;
            }
        }

        return $flat;
    }

    private function next(string $key): mixed
    {
        $queue = $this->f3->get(self::MKEY . $key);

        if (!is_array($queue) || $queue === []) {
            return null;
        }

        if (!isset($this->cursor[$key])) {
            $this->cursor[$key] = $this->flatten($queue);
        }

        while ($this->cursor[$key] !== []) {
            $item = array_shift($this->cursor[$key]);

            if (!is_array($item)) {
                return $item;
            }

            $middleware = array_pop($item);

            foreach ($item as $matcher) {
                if ($matcher === true) {
                    continue;
                }

                if ($matcher === false) {
                    continue 2;
                }

                if (!$this->f3->call($matcher)) {
                    continue 2;
                }
            }

            return $middleware;
        }

        return null;
    }
}