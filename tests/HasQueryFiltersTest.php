<?php

use Dipeshpokhrel\ModelFilter\Filters\ExactMatch;
use Dipeshpokhrel\ModelFilter\Filters\TextSearch;
use Dipeshpokhrel\ModelFilter\Tests\Models\TestModel;

it('returns filters from model', function (): void {
    $model = new TestModel;
    $filters = $model->filters();

    $this->assertCount(2, $filters);
    $this->assertInstanceOf(TextSearch::class, $filters[0]);
    $this->assertInstanceOf(ExactMatch::class, $filters[1]);
});

it('returns allowed sorts', function (): void {
    $model = new TestModel;

    $this->assertEquals(['title', 'created_at'], $model->allowedSorts());
});

it('returns default sort', function (): void {
    $model = new TestModel;

    $this->assertEquals('title', $model->defaultSort());
});
