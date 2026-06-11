<?php

namespace Dipeshpokhrel\ModelFilter;

use Closure;
use Dipeshpokhrel\ModelFilter\Filters\Custom;
use Dipeshpokhrel\ModelFilter\Filters\ExactMatch;
use Dipeshpokhrel\ModelFilter\Filters\NullCheck;
use Dipeshpokhrel\ModelFilter\Filters\RelationshipExists;
use Dipeshpokhrel\ModelFilter\Filters\TextSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

trait HasQueryFilters
{
    /**
     * Get the filters for this model.
     *
     * @return list<Filter>
     */
    public function filters(): array
    {
        $fillable = $this->getFillable();

        if (empty($fillable)) {
            return [];
        }

        $stringColumns = array_filter($fillable, function (string $column) {
            return in_array($this->getColumnType($column), ['string', 'text'], true);
        });

        if (empty($stringColumns)) {
            return [];
        }

        return [
            TextSearch::make('q')->columns(array_values($stringColumns)),
        ];
    }

    /**
     * Get the allowed sort columns.
     *
     * @return list<string>
     */
    public function allowedSorts(): array
    {
        return ['id'];
    }

    /**
     * Get the default sort column.
     */
    public function defaultSort(): string
    {
        return 'id';
    }

    /**
     * Apply filters from the model to the query.
     */
    public function scopeApplyFilter(Builder $query, Request $request, ?Closure $customize = null): Builder
    {
        $filters = $this->filters();

        if ($customize !== null) {
            $customize($filters, $request);
        }

        foreach ($filters as $filter) {
            $value = $request->input($filter->getParameter());

            if ($value === null) {
                if ($filter->getDefault() !== null) {
                    $value = $filter->getDefault();
                } else {
                    continue;
                }
            }

            $filter($query, $value);
        }

        return $query;
    }

    /**
     * Apply sorting from the model to the query.
     */
    public function scopeApplySort(Builder $query, Request $request, ?Closure $customize = null): Builder
    {
        $sortDir = $request->input('sort_dir') === 'desc' ? 'desc' : 'asc';
        $sortBy = $request->input('sort_by');

        if ($customize !== null) {
            $sortBy = $sortBy ?? $this->defaultSort();
            $customize($query, $sortBy, $sortDir);

            return $query;
        }

        $allowed = $this->allowedSorts();
        $sortBy = in_array($sortBy, $allowed, true)
            ? $sortBy
            : $this->defaultSort();

        return $query->orderBy($sortBy, $sortDir);
    }

    /**
     * @param  list<string>  $columns
     */
    protected function textSearch(string $parameter, array $columns = []): TextSearch
    {
        $filter = TextSearch::make($parameter);

        if ($columns !== []) {
            $filter->columns($columns);
        }

        return $filter;
    }

    protected function exactMatch(string $parameter): ExactMatch
    {
        return ExactMatch::make($parameter);
    }

    protected function relationshipExists(string $parameter): RelationshipExists
    {
        return RelationshipExists::make($parameter);
    }

    protected function nullCheck(string $parameter): NullCheck
    {
        return NullCheck::make($parameter);
    }

    protected function custom(string $parameter, Closure $handler): Custom
    {
        return Custom::make($parameter, $handler);
    }
}
