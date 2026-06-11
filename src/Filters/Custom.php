<?php

namespace Dipeshpokhrel\ModelFilter\Filters;

use Closure;
use Dipeshpokhrel\ModelFilter\Filter;
use Illuminate\Database\Eloquent\Builder;

class Custom extends Filter
{
    public function __construct(string $parameter, ?Closure $handler = null)
    {
        parent::__construct($parameter, $handler);
    }

    public function handle(Builder $query, mixed $value): void
    {
        // No default behavior — always use via using() or constructor callback.
    }
}
