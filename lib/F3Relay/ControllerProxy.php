<?php

namespace F3Relay;

use Base;
use Closure;
use ReflectionClass;

final class ControllerProxy
{
    private ?Closure $after;
    private ?array $args;
    private ?Closure $before;
    private object $controller;

    private function __construct(object $controller, ?array $args, ?callable $before = null, ?callable $after = null)
    {
        $this->controller = $controller;
        $this->args = $args;
        $this->before = $before ? $before(...) : null;
        $this->after = $after ? $after(...) : null;
    }

    public static function install(?callable $before = null, ?callable $after = null): void
    {
        Base::instance()->set('CONTAINER', static function (string $class, ?array $args = null) use ($before, $after) {
            $reflection = new ReflectionClass($class);
            $controller = method_exists($class, '__construct') && $args
                ? $reflection->newInstanceArgs($args)
                : $reflection->newInstance();

            return new self($controller, $args, $before, $after);
        });
    }

    public function __call(string $name, array $arguments): mixed
    {
        return $this->controller->{$name}(...$arguments);
    }

    public function afterroute(Base $f3, array $params = []): mixed
    {
        if (method_exists($this->controller, 'afterroute')) {
            $result = $this->controller->afterroute($f3, $params);
            if ($result === false) {
                return false;
            }
        }

        if ($this->after) {
            return ($this->after)($params, $this->controller, $this->args);
        }

        return null;
    }

    public function beforeroute(Base $f3, array $params = []): mixed
    {
        if ($this->before && ($this->before)($params, $this->controller, $this->args) === false) {
            return false;
        }

        if (method_exists($this->controller, 'beforeroute')) {
            return $this->controller->beforeroute($f3, $params);
        }

        return null;
    }
}