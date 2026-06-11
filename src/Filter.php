<?php

namespace Dipeshpokhrel\ModelFilter;

use Closure;
use Illuminate\Database\Eloquent\Builder;

abstract class Filter
{
    protected ?string $parameter = null;

    protected mixed $default = null;

    protected bool $required = false;

    protected ?Closure $customHandler = null;

    public static function make(string $parameter, ?Closure $handler = null): static
    {
        /** @phpstan-ignore new.static */
        return new static($parameter, $handler);
    }

    public function __construct(string $parameter, ?Closure $handler = null)
    {
        $this->parameter = $parameter;
        $this->customHandler = $handler;
    }

    abstract public function handle(Builder $query, mixed $value): void;

    public function __invoke(Builder $query, mixed $value): void
    {
        if ($this->customHandler !== null) {
            ($this->customHandler)($query, $value);

            return;
        }

        $this->handle($query, $value);
    }

    public function using(Closure $handler): static
    {
        $this->customHandler = $handler;

        return $this;
    }

    public function getParameter(): string
    {
        return $this->parameter;
    }

    public function getDefault(): mixed
    {
        return $this->default;
    }

    public function isRequired(): bool
    {
        return $this->required;
    }

    public function default(mixed $default): static
    {
        $this->default = $default;

        return $this;
    }

    public function required(): static
    {
        $this->required = true;

        return $this;
    }
}
