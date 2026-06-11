<?php

namespace Dipeshpokhrel\ModelFilter\Filters;

use Dipeshpokhrel\ModelFilter\Filter;
use Illuminate\Database\Eloquent\Builder;

class NullCheck extends Filter
{
    protected string $column;

    public function __construct(string $parameter, ?\Closure $handler = null)
    {
        parent::__construct($parameter, $handler);

        $this->column = $parameter;
    }

    public function column(string $column): static
    {
        $this->column = $column;

        return $this;
    }

    /**
     * @param  array<string, string>  $mapping
     */
    public function mapping(array $mapping): static
    {
        return $this->using(function (Builder $query, mixed $value) use ($mapping): void {
            $column = $this->column;
            $match = $mapping[$value] ?? null;

            if ($match === 'null') {
                $query->whereNull($column);
            } elseif ($match === 'not_null') {
                $query->whereNotNull($column);
            }
        });
    }

    public function handle(Builder $query, mixed $value): void
    {
        $query->whereNull($this->column);
    }
}
