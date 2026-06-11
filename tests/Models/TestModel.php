<?php

namespace Dipeshpokhrel\ModelFilter\Tests\Models;

use Dipeshpokhrel\ModelFilter\HasQueryFilters;
use Illuminate\Database\Eloquent\Model;

class TestModel extends Model
{
    use HasQueryFilters;

    protected $fillable = ['title', 'body', 'status_id'];

    public function filters(): array
    {
        return [
            $this->textSearch('q', ['title', 'body']),
            $this->exactMatch('status_id'),
        ];
    }

    public function allowedSorts(): array
    {
        return ['title', 'created_at'];
    }

    public function defaultSort(): string
    {
        return 'title';
    }
}
