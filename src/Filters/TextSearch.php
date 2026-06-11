<?php

namespace Dipeshpokhrel\ModelFilter\Filters;

use Closure;
use Dipeshpokhrel\ModelFilter\Filter;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\Builder;

class TextSearch extends Filter
{
    /** @var list<string> */
    protected array $columns = [];

    protected ?string $mode = null;

    public function __construct(string $parameter, ?Closure $handler = null)
    {
        parent::__construct($parameter, $handler);

        $this->columns = [$parameter];
    }

    /**
     * @param  list<string>  $columns
     */
    public function columns(array $columns): static
    {
        $this->columns = $columns;

        return $this;
    }

    public function mode(?string $mode): static
    {
        $this->mode = $mode;

        return $this;
    }

    public function handle(Builder $query, mixed $value): void
    {
        $value = (string) $value;

        if ($value === '') {
            return;
        }

        $connection = $query->getConnection();
        $driverName = $connection instanceof Connection ? $connection->getDriverName() : 'mysql';
        $mode = $this->mode ?? ($driverName === 'pgsql' ? 'ilike' : 'like');

        $query->where(function (Builder $sub) use ($value, $mode): void {
            foreach ($this->columns as $column) {
                $sub->orWhere($column, $mode, "%{$value}%");
            }
        });
    }
}
