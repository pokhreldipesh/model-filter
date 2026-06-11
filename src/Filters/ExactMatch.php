<?php

namespace Dipeshpokhrel\ModelFilter\Filters;

use Dipeshpokhrel\ModelFilter\Filter;
use Illuminate\Database\Eloquent\Builder;

class ExactMatch extends Filter
{
    public function handle(Builder $query, mixed $value): void
    {
        $query->where($this->parameter, $value);
    }
}
