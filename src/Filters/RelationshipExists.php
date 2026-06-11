<?php

namespace Dipeshpokhrel\ModelFilter\Filters;

use Dipeshpokhrel\ModelFilter\Filter;
use Illuminate\Database\Eloquent\Builder;

class RelationshipExists extends Filter
{
    protected ?string $relation = null;

    public function relation(string $relation): static
    {
        $this->relation = $relation;

        return $this;
    }

    public function handle(Builder $query, mixed $value): void
    {
        $relation = $this->relation ?? $this->parameter;

        $query->whereHas($relation, function (Builder $sub) use ($value): void {
            $table = $sub->getModel()->getTable();
            $sub->where("{$table}.id", $value);
        });
    }
}
